<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Barang;
use App\Models\BarangMasuk;
use App\Models\Kategori;
use App\Models\Permintaan;
use App\Models\PermintaanFifoLog;
use App\Models\StokMovement;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AdminController extends Controller
{
    public function masterDataIndex()
    {
        $barangRows = Barang::with(['barangMasuks:id,barang_id', 'kategori:id,nama_kategori'])
            ->orderBy('id')
            ->get();

        $barangs = $barangRows
            ->groupBy(function (Barang $barang) {
                return mb_strtolower(trim($barang->nama_barang)) . '|' . mb_strtolower(trim($barang->satuan));
            })
            ->map(function ($items) {
                $first = $items->first();

                return (object) [
                    'id' => $first->id,
                    'id_list' => $items->pluck('id')->values(),
                    'nama_barang' => $first->nama_barang,
                    'stok_sedia' => (int) $items->sum('stok_sedia'),
                    'satuan' => $first->satuan,
                    'kategori' => $first->kategori,
                    'id_barang_masuk_list' => $items
                        ->flatMap(fn ($barang) => $barang->barangMasuks->pluck('id'))
                        ->unique()
                        ->sort()
                        ->values(),
                ];
            })
            ->values();

        $kategoris = Kategori::with(['barangs:id,kategori_id'])
            ->orderBy('id')
            ->get();

        $barangMasuks = BarangMasuk::with(['barang:id,nama_barang,stok_sedia,satuan'])
            ->latest('id')
            ->get();

        $unitMonthlyQuota = AppSetting::getInt('unit_monthly_quota', Permintaan::UNIT_MONTHLY_QUOTA);

        return view('admin.master-data', compact('barangs', 'kategoris', 'barangMasuks', 'unitMonthlyQuota'));
    }

    public function updateUnitMonthlyQuota(Request $request)
    {
        $validated = $request->validate([
            'unit_monthly_quota' => 'required|integer|min:1|max:100000',
        ]);

        AppSetting::putValue('unit_monthly_quota', (string) $validated['unit_monthly_quota']);

        return back()->with('success', 'Kuota bulanan unit kerja berhasil diperbarui.');
    }

    public function storeKategori(Request $request)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori',
        ]);

        Kategori::create([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function storeBarangMaster(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'kategori_id' => 'required|exists:kategoris,id',
            'jumlah_barang' => 'required|integer|min:1',
            'harga_satuan' => 'required|numeric|min:0|max:999999999.99',
            'satuan' => 'required|string|max:50',
        ]);

        DB::transaction(function () use ($validated) {
            $namaBarang = trim($validated['nama_barang']);
            $satuan = trim($validated['satuan']);

            $barang = Barang::query()
                ->where('nama_barang', $namaBarang)
                ->lockForUpdate()
                ->first();

            if (!$barang) {
                $barang = Barang::create([
                    'nama_barang' => $namaBarang,
                    'stok_sedia' => 0,
                    'satuan' => $satuan,
                    'kategori_id' => (int) $validated['kategori_id'],
                ]);
            } else {
                $barang->update([
                    'kategori_id' => (int) $validated['kategori_id'],
                ]);
            }

            BarangMasuk::create([
                'barang_id' => $barang->id,
                'nama_barang' => $barang->nama_barang,
                'jumlah_barang' => (int) $validated['jumlah_barang'],
                'harga_persatuan' => $validated['harga_satuan'],
                'sisa_jumlah' => (int) $validated['jumlah_barang'],
            ]);

            $stokTersedia = (int) $barang->barangMasuks()->sum('sisa_jumlah');
            $barang->update(['stok_sedia' => $stokTersedia]);
        });

        return back()->with('success', 'Barang berhasil ditambahkan ke stok.');
    }

    public function updateKategori(Request $request, int $id)
    {
        $validated = $request->validate([
            'nama_kategori' => 'required|string|max:255|unique:kategoris,nama_kategori,' . $id . ',id',
        ]);

        $kategori = Kategori::query()->findOrFail($id);
        $kategori->update([
            'nama_kategori' => trim($validated['nama_kategori']),
        ]);

        return back()->with('success', 'Kategori berhasil diubah.');
    }

    public function destroyKategori(int $id)
    {
        $kategori = Kategori::query()->findOrFail($id);
        $kategori->delete();

        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    public function verifikasiIndex()
    {
        $permintaanList = Permintaan::with(['user', 'barang', 'fifoLogs.barangMasuk'])
            ->whereIn('status', ['pending', 'verified', 'approved', 'ready_pickup'])
            ->latest()
            ->get();

        $reportYears = Permintaan::query()
            ->selectRaw('YEAR(created_at) as year')
            ->whereNotNull('created_at')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year')
            ->filter()
            ->values();

        if ($reportYears->isEmpty()) {
            $reportYears = collect([(int) now()->year]);
        }

        $statusCounts = [
            'pending' => Permintaan::where('status', 'pending')->count(),
            'verified' => Permintaan::where('status', 'verified')->count(),
            'approved' => Permintaan::where('status', 'approved')->count(),
            'ready_pickup' => Permintaan::where('status', 'ready_pickup')->count(),
        ];

        return view('admin.verifikasi', compact('permintaanList', 'statusCounts', 'reportYears'));
    }

    public function downloadReport(Request $request)
    {
        $validated = $request->validate([
            'periode' => 'required|in:bulanan,tahunan',
            'bulan' => 'nullable|integer|min:1|max:12',
            'tahun' => 'required|integer|min:2000|max:2100',
            'format' => 'required|in:pdf,excel',
        ]);

        $periode = $validated['periode'];
        $tahun = (int) $validated['tahun'];
        $bulan = isset($validated['bulan']) ? (int) $validated['bulan'] : null;

        if ($periode === 'bulanan' && $bulan === null) {
            return back()->withErrors(['bulan' => 'Bulan wajib diisi untuk laporan bulanan.']);
        }

        $query = Permintaan::with(['user', 'barang'])->whereYear('created_at', $tahun);
        if ($periode === 'bulanan') {
            $query->whereMonth('created_at', $bulan);
        }

        $items = $query->latest()->get();

        $statusCounts = [
            'pending' => $items->where('status', Permintaan::STATUS_PENDING)->count(),
            'verified' => $items->where('status', Permintaan::STATUS_VERIFIED)->count(),
            'approved' => $items->where('status', Permintaan::STATUS_APPROVED)->count(),
            'ready_pickup' => $items->where('status', Permintaan::STATUS_READY_PICKUP)->count(),
            'rejected' => $items->where('status', Permintaan::STATUS_REJECTED)->count(),
        ];

        $periodLabel = $periode === 'bulanan'
            ? 'Bulanan - ' . Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F Y')
            : 'Tahunan - ' . $tahun;

        $filename = $periode === 'bulanan'
            ? 'laporan-permintaan-' . $tahun . '-' . str_pad((string) $bulan, 2, '0', STR_PAD_LEFT)
            : 'laporan-permintaan-' . $tahun;

        $viewData = [
            'items' => $items,
            'statusCounts' => $statusCounts,
            'periodLabel' => $periodLabel,
            'generatedAt' => now(),
        ];

        if ($validated['format'] === 'pdf') {
            $options = new Options();
            $options->set('isRemoteEnabled', true);

            $dompdf = new Dompdf($options);
            $html = view('admin.reports.permintaan-pdf', $viewData)->render();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();

            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.pdf"',
            ]);
        }

        $content = view('admin.reports.permintaan-excel', $viewData)->render();

        return response($content, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
        ]);
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak,siap_diambil',
        ]);

        $permintaan = Permintaan::findOrFail($id);

        $statusTransitions = [
            'disetujui' => [
                Permintaan::STATUS_PENDING => Permintaan::STATUS_VERIFIED,
            ],
            'ditolak' => [
                Permintaan::STATUS_PENDING => Permintaan::STATUS_REJECTED,
                Permintaan::STATUS_VERIFIED => Permintaan::STATUS_REJECTED,
                Permintaan::STATUS_APPROVED => Permintaan::STATUS_REJECTED,
            ],
            'siap_diambil' => [
                Permintaan::STATUS_APPROVED => Permintaan::STATUS_READY_PICKUP,
            ],
        ];

        if ($request->status === 'disetujui' && $permintaan->status === Permintaan::STATUS_VERIFIED) {
            if ($permintaan->needsAtasanApproval()) {
                return back()->with('error', 'Permintaan ini wajib disetujui Pimpinan karena melewati batas jumlah atau kuota bulanan unit kerja.');
            }

            $statusTransitions['disetujui'][Permintaan::STATUS_VERIFIED] = Permintaan::STATUS_APPROVED;
        }

        $targetStatus = $statusTransitions[$request->status][$permintaan->status] ?? null;
        if ($targetStatus === null) {
            return back()->with('error', 'Transisi status tidak valid dari ' . $permintaan->status . '.');
        }

        if ($targetStatus === Permintaan::STATUS_READY_PICKUP) {
            try {
                DB::transaction(function () use ($permintaan, $targetStatus) {
                    $barang = Barang::query()->lockForUpdate()->findOrFail($permintaan->barang_id);

                    $totalStok = (int) $barang->barangMasuks()
                        ->where('sisa_jumlah', '>', 0)
                        ->lockForUpdate()
                        ->sum('sisa_jumlah');

                    if ($totalStok < (int) $permintaan->jumlah) {
                        throw ValidationException::withMessages([
                            'status' => 'Stok tidak cukup untuk menyiapkan permintaan ini.',
                        ]);
                    }

                    $remaining = (int) $permintaan->jumlah;
                    foreach ($barang->barangMasuks()
                        ->where('sisa_jumlah', '>', 0)
                        ->orderBy('created_at')
                        ->orderBy('id_barang_masuk')
                        ->lockForUpdate()
                        ->cursor() as $masuk) {
                        if ($remaining <= 0) {
                            break;
                        }

                        $deduct = min($remaining, (int) $masuk->sisa_jumlah);
                        $masuk->decrement('sisa_jumlah', $deduct);

                        PermintaanFifoLog::create([
                            'permintaan_id' => $permintaan->id,
                            'barang_masuk_id' => $masuk->id_barang_masuk,
                            'jumlah_terpakai' => $deduct,
                        ]);

                        $remaining -= $deduct;
                    }

                    $stokTersedia = (int) $barang->barangMasuks()->sum('sisa_jumlah');
                    $barang->update(['stok_sedia' => $stokTersedia]);

                    StokMovement::create([
                        'barang_id' => $barang->id,
                        'jumlah' => (int) $permintaan->jumlah,
                        'tipe' => 'keluar',
                        'keterangan' => 'Keluar untuk permintaan #' . $permintaan->id,
                    ]);

                    $permintaan->update(['status' => $targetStatus]);
                });
            } catch (ValidationException $e) {
                return back()->with('error', $e->validator->errors()->first('status'));
            }

            session()->flash('success', 'Permintaan #' . $id . ' berhasil diproses.');
            return back();
        }

        $permintaan->update(['status' => $targetStatus]);

        session()->flash('success', 'Permintaan #' . $id . ' berhasil diproses.');
        return back();
    }
}


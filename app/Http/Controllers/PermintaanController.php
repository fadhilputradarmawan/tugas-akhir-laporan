<?php

namespace App\Http\Controllers;

use App\Models\AppSetting;
use App\Models\Permintaan;
use App\Models\Barang;
use App\Models\Kategori;
use Dompdf\Dompdf;
use Dompdf\Options;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\Rule;

class PermintaanController extends Controller
{
    public function index()
    {
        $barang = Barang::all();
        $pending = Permintaan::whereIn('status', ['pending', 'verified'])->count();

        return view('permintaan.index', compact('barang', 'pending'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'barang_id' => ['required', 'integer', Rule::exists('barangs', 'id')],
            'jumlah' => [
                'required',
                'integer',
                'min:1',
                function ($attribute, $value, $fail) use ($request) {
                    $barang = Barang::find($request->barang_id);

                    if (!$barang) {
                        return;
                    }

                    $stokTersedia = (int) $barang->barangMasuks()->sum('sisa_jumlah');
                    if ((int) $value > $stokTersedia) {
                        $fail('Jumlah melebihi stok tersedia saat ini (' . $stokTersedia . ').');
                    }
                },
            ],
            'keperluan' => 'required|string|max:500',
        ]);

        $user = $request->user();
        $jumlah = (int) $request->jumlah;

        $requiresByJumlah = $jumlah > Permintaan::ATASAN_APPROVAL_THRESHOLD;
        $requiresByKuota = $this->willExceedUnitMonthlyQuota($user->unit_kerja, $jumlah);

        $atasanReason = match (true) {
            $requiresByJumlah && $requiresByKuota => Permintaan::ATASAN_REASON_JUMLAH_DAN_KUOTA,
            $requiresByJumlah => Permintaan::ATASAN_REASON_JUMLAH,
            $requiresByKuota => Permintaan::ATASAN_REASON_KUOTA,
            default => Permintaan::ATASAN_REASON_NONE,
        };

        Permintaan::create([
            'user_id' => auth()->id(),
            'barang_id' => $request->barang_id,
            'jumlah' => $jumlah,
            'keperluan' => $request->keperluan,
            'status' => 'pending',
            'requires_atasan_approval' => $requiresByJumlah || $requiresByKuota,
            'atasan_approval_reason' => $atasanReason,
        ]);

        session()->flash('success', 'Permintaan berhasil dikirim dan menunggu verifikasi!');

        return back();
    }

    private function willExceedUnitMonthlyQuota(?string $unitKerja, int $newJumlah): bool
    {
        if ($unitKerja === null || trim($unitKerja) === '') {
            return false;
        }

        $monthlyQuota = AppSetting::getInt('unit_monthly_quota', Permintaan::UNIT_MONTHLY_QUOTA);

        $usedInMonth = Permintaan::query()
            ->whereHas('user', function ($query) use ($unitKerja) {
                $query->where('unit_kerja', $unitKerja);
            })
            ->whereBetween('created_at', [
                now()->startOfMonth(),
                now()->endOfMonth(),
            ])
            ->where('status', '!=', Permintaan::STATUS_REJECTED)
            ->sum('jumlah');

        return ((int) $usedInMonth + $newJumlah) > $monthlyQuota;
    }

    public function history()
    {
        $histori = Permintaan::where('user_id', auth()->id())
            ->with(['user', 'barang'])
            ->latest()
            ->limit(10)
            ->get();
        return view('permintaan.history', compact('histori'));
    }

    public function verifikasi($id)
    {
        session()->flash('success', 'Permintaan #' . $id . ' berhasil diverifikasi!');
        return back()->with('success', 'Permintaan berhasil diverifikasi');
    }

    public function approval(Request $request, $id)
    {
        $status = $request->status;
        session()->flash('success', 'Permintaan #' . $id . ' ' . ($status == 'disetujui' ? 'disetujui' : 'ditolak'));
        return back();
    }

    public function dashboard(Request $request)
    {
        $user = $request->user();
        $isReset = $request->boolean('reset');
        $hasFilterInput = $request->hasAny(['periode', 'tanggal_dari', 'tanggal_sampai']);

        if ($isReset && $user) {
            $user->update([
                'dashboard_filter_periode' => 'bulan',
                'dashboard_filter_tanggal_dari' => null,
                'dashboard_filter_tanggal_sampai' => null,
            ]);
        }

        $periode = $hasFilterInput
            ? $request->query('periode', 'bulan')
            : ($user?->dashboard_filter_periode ?? 'bulan');
        $allowedPeriods = ['minggu', 'bulan', 'tahun', 'semua', 'custom'];
        if (!in_array($periode, $allowedPeriods, true)) {
            $periode = 'bulan';
        }

        $tanggalDari = $hasFilterInput
            ? $request->query('tanggal_dari')
            : ($user?->dashboard_filter_tanggal_dari?->format('Y-m-d'));
        $tanggalSampai = $hasFilterInput
            ? $request->query('tanggal_sampai')
            : ($user?->dashboard_filter_tanggal_sampai?->format('Y-m-d'));

        $tanggalDari = $tanggalDari ?: null;
        $tanggalSampai = $tanggalSampai ?: null;

        $customDateError = null;
        $startDate = null;
        $endDate = null;

        if (($tanggalDari || $tanggalSampai) && $periode !== 'custom') {
            $periode = 'custom';
        }

        $baseQuery = Permintaan::query();
        if ($periode === 'minggu') {
            $baseQuery->whereBetween('permintaans.created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek(),
            ]);
        } elseif ($periode === 'bulan') {
            $baseQuery->whereBetween('permintaans.created_at', [
                Carbon::now()->startOfMonth(),
                Carbon::now()->endOfMonth(),
            ]);
        } elseif ($periode === 'tahun') {
            $baseQuery->whereBetween('permintaans.created_at', [
                Carbon::now()->startOfYear(),
                Carbon::now()->endOfYear(),
            ]);
        } elseif ($periode === 'custom') {
            if (!empty($tanggalDari) && !empty($tanggalSampai)) {
                try {
                    $startDate = Carbon::parse($tanggalDari)->startOfDay();
                    $endDate = Carbon::parse($tanggalSampai)->endOfDay();

                    if ($startDate->gt($endDate)) {
                        $customDateError = 'Tanggal dari tidak boleh lebih besar dari tanggal sampai.';
                    } else {
                        $baseQuery->whereBetween('permintaans.created_at', [$startDate, $endDate]);
                    }
                } catch (\Throwable $th) {
                    $customDateError = 'Format tanggal tidak valid.';
                }
            } elseif ($tanggalDari || $tanggalSampai) {
                $customDateError = 'Isi tanggal dari dan tanggal sampai untuk filter custom.';
            }
        }

        $totalBarang = Barang::count();
        $pending = (clone $baseQuery)->whereIn('permintaans.status', ['pending', 'verified'])->count();
        $disetujui = (clone $baseQuery)->where('permintaans.status', 'approved')->count();
        $siapDiambil = (clone $baseQuery)->where('permintaans.status', 'ready_pickup')->count();
        $ditolak = (clone $baseQuery)->where('permintaans.status', 'rejected')->count();
        $recentPermintaan = (clone $baseQuery)
            ->with(['user', 'barang'])
            ->latest()
            ->limit(8)
            ->get();

        // Monitoring data hanya untuk atasan
        $isAtasan = auth()->user()->role === 'atasan';
        if ($isAtasan) {
            $monitoringPenggunaan = (clone $baseQuery)
                ->selectRaw("COALESCE(NULLIF(TRIM(users.unit_kerja), ''), 'Unit Tidak Diketahui') as unit_kerja")
                ->selectRaw('SUM(permintaan_fifo_logs.jumlah_terpakai) as total_konsumsi')
                ->selectRaw('COUNT(DISTINCT permintaans.id) as total_transaksi')
                ->selectRaw('COALESCE(SUM(permintaan_fifo_logs.jumlah_terpakai * barang_masuks.harga_persatuan), 0) as total_biaya')
                ->join('users', 'users.id', '=', 'permintaans.user_id')
                ->join('permintaan_fifo_logs', 'permintaan_fifo_logs.permintaan_id', '=', 'permintaans.id')
                ->join('barang_masuks', 'barang_masuks.id', '=', 'permintaan_fifo_logs.barang_masuk_id')
                ->where('permintaans.status', Permintaan::STATUS_READY_PICKUP)
                ->groupBy('users.unit_kerja')
                ->orderByDesc('total_biaya')
                ->orderByDesc('total_konsumsi')
                ->orderByDesc('total_transaksi')
                ->limit(10)
                ->get();
            $maksBiayaUnit = (float) ($monitoringPenggunaan->max('total_biaya') ?? 0);

            $endTrendMonth = Carbon::now()->startOfMonth();
            $startTrendMonth = (clone $endTrendMonth)->subMonths(11)->startOfMonth();
            $monthKeys = collect(range(0, 11))
                ->map(fn (int $offset) => (clone $startTrendMonth)->addMonths($offset)->format('Y-m'));
            $trenBiayaBulananLabels = collect(range(0, 11))
                ->map(fn (int $offset) => (clone $startTrendMonth)->addMonths($offset)->translatedFormat('M Y'))
                ->values();

            $trendRows = Permintaan::query()
                ->selectRaw("COALESCE(NULLIF(TRIM(users.unit_kerja), ''), 'Unit Tidak Diketahui') as unit_kerja")
                ->selectRaw("DATE_FORMAT(permintaans.created_at, '%Y-%m') as bulan_key")
                ->selectRaw('COALESCE(SUM(permintaan_fifo_logs.jumlah_terpakai * barang_masuks.harga_persatuan), 0) as total_biaya')
                ->join('users', 'users.id', '=', 'permintaans.user_id')
                ->join('permintaan_fifo_logs', 'permintaan_fifo_logs.permintaan_id', '=', 'permintaans.id')
                ->join('barang_masuks', 'barang_masuks.id', '=', 'permintaan_fifo_logs.barang_masuk_id')
                ->where('permintaans.status', Permintaan::STATUS_READY_PICKUP)
                ->whereBetween('permintaans.created_at', [
                    (clone $startTrendMonth)->startOfDay(),
                    (clone $endTrendMonth)->endOfMonth()->endOfDay(),
                ])
                ->groupBy('unit_kerja', 'bulan_key')
                ->orderBy('bulan_key')
                ->get();

            $topTrendUnits = $trendRows
                ->groupBy('unit_kerja')
                ->map(fn ($rows) => (float) $rows->sum('total_biaya'))
                ->sortDesc()
                ->take(5)
                ->keys();

            $trenBiayaBulananSeries = $topTrendUnits
                ->map(function (string $unitKerja) use ($trendRows, $monthKeys) {
                    $rowsByMonth = $trendRows
                        ->where('unit_kerja', $unitKerja)
                        ->keyBy('bulan_key');

                    return [
                        'name' => $unitKerja,
                        'data' => $monthKeys
                            ->map(fn (string $key) => (float) ($rowsByMonth->get($key)->total_biaya ?? 0))
                            ->values()
                            ->all(),
                    ];
                })
                ->values();

            $kategoriBreakdown = (clone $baseQuery)
                ->selectRaw('kategoris.nama_kategori as kategori')
                ->selectRaw('COALESCE(SUM(permintaan_fifo_logs.jumlah_terpakai * barang_masuks.harga_persatuan), 0) as total_biaya')
                ->join('barangs', 'barangs.id', '=', 'permintaans.barang_id')
                ->join('kategoris', 'kategoris.id', '=', 'barangs.kategori_id')
                ->join('permintaan_fifo_logs', 'permintaan_fifo_logs.permintaan_id', '=', 'permintaans.id')
                ->join('barang_masuks', 'barang_masuks.id', '=', 'permintaan_fifo_logs.barang_masuk_id')
                ->where('permintaans.status', Permintaan::STATUS_READY_PICKUP)
                ->groupBy('kategoris.id', 'kategoris.nama_kategori')
                ->orderByDesc('total_biaya')
                ->get();

            $avgBiaya = $monitoringPenggunaan->avg('total_biaya') ?? 0;
            $threshold = $avgBiaya * 1.5;
            $anomaliUnits = $monitoringPenggunaan
                ->filter(fn ($item) => (float) $item->total_biaya > $threshold)
                ->values();
        } else {
            $monitoringPenggunaan = collect();
            $maksBiayaUnit = 0;
            $trenBiayaBulananLabels = [];
            $trenBiayaBulananSeries = [];
            $kategoriBreakdown = collect();
            $anomaliUnits = collect();
        }

        $labelPeriode = match ($periode) {
            'minggu' => 'Minggu Ini',
            'bulan' => 'Bulan Ini',
            'tahun' => 'Tahun Ini',
            'custom' => $startDate && $endDate
                ? 'Custom: ' . $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y')
                : 'Custom Range',
            default => 'Semua Periode',
        };

        if (($hasFilterInput || $isReset) && $user) {
            $user->update([
                'dashboard_filter_periode' => $periode,
                'dashboard_filter_tanggal_dari' => $tanggalDari,
                'dashboard_filter_tanggal_sampai' => $tanggalSampai,
            ]);
        }

        return view('home.dashboard', [
            'totalBarang' => $totalBarang,
            'pending' => $pending,
            'disetujui' => $disetujui,
            'siapDiambil' => $siapDiambil,
            'ditolak' => $ditolak,
            'recentPermintaan' => $recentPermintaan,
            'periodeAktif' => $periode,
            'labelPeriode' => $labelPeriode,
            'tanggalDari' => $tanggalDari,
            'tanggalSampai' => $tanggalSampai,
            'customDateError' => $customDateError,
            'monitoringPenggunaan' => $monitoringPenggunaan,
            'maksBiayaUnit' => $maksBiayaUnit,
            'trenBiayaBulananLabels' => $trenBiayaBulananLabels,
            'trenBiayaBulananSeries' => $trenBiayaBulananSeries,
            'kategoriBreakdown' => $kategoriBreakdown,
            'anomaliUnits' => $anomaliUnits,
            'isAtasan' => $isAtasan,
        ]);
    }

    public function downloadMonitoring(Request $request)
    {
        if (auth()->user()->role !== 'atasan') {
            abort(403, 'Unauthorized');
        }

        $format = $request->query('format', 'excel');
        $periode = $request->query('periode', 'bulan');

        $baseQuery = Permintaan::query();
        if ($periode === 'minggu') {
            $baseQuery->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
        } elseif ($periode === 'bulan') {
            $baseQuery->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()]);
        } elseif ($periode === 'tahun') {
            $baseQuery->whereBetween('created_at', [Carbon::now()->startOfYear(), Carbon::now()->endOfYear()]);
        }

        $monitoringData = (clone $baseQuery)
            ->selectRaw("COALESCE(NULLIF(TRIM(users.unit_kerja), ''), 'Unit Tidak Diketahui') as unit_kerja")
            ->selectRaw('SUM(permintaan_fifo_logs.jumlah_terpakai) as total_konsumsi')
            ->selectRaw('COUNT(DISTINCT permintaans.id) as total_transaksi')
            ->selectRaw('COALESCE(SUM(permintaan_fifo_logs.jumlah_terpakai * barang_masuks.harga_persatuan), 0) as total_biaya')
            ->join('users', 'users.id', '=', 'permintaans.user_id')
            ->join('permintaan_fifo_logs', 'permintaan_fifo_logs.permintaan_id', '=', 'permintaans.id')
            ->join('barang_masuks', 'barang_masuks.id', '=', 'permintaan_fifo_logs.barang_masuk_id')
            ->where('permintaans.status', Permintaan::STATUS_READY_PICKUP)
            ->groupBy('users.unit_kerja')
            ->orderByDesc('total_biaya')
            ->get();

        $periodLabel = match ($periode) {
            'minggu' => 'Minggu Ini',
            'bulan' => 'Bulan Ini',
            'tahun' => 'Tahun Ini',
            default => 'Semua Periode',
        };

        $filename = 'monitoring-unit-kerja-' . Carbon::now()->format('Y-m-d');

        if ($format === 'pdf') {
            $options = new Options();
            $options->set('isRemoteEnabled', true);
            $dompdf = new Dompdf($options);
            $html = view('home.reports.monitoring-pdf', [
                'monitoringData' => $monitoringData,
                'periodLabel' => $periodLabel,
                'generatedAt' => now(),
            ])->render();
            $dompdf->loadHtml($html);
            $dompdf->setPaper('A4', 'landscape');
            $dompdf->render();
            return response($dompdf->output(), 200, [
                'Content-Type' => 'application/pdf',
                'Content-Disposition' => 'attachment; filename="' . $filename . '.pdf"',
            ]);
        }

        $content = view('home.reports.monitoring-excel', [
            'monitoringData' => $monitoringData,
            'periodLabel' => $periodLabel,
            'generatedAt' => now(),
        ])->render();
        return response($content, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '.xls"',
        ]);
    }


}

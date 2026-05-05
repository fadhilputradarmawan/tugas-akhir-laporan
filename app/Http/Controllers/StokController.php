<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\StokMovement;
use App\Models\BarangMasuk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StokController extends Controller
{
    public function index(Request $request)
    {
        $barangs = Barang::query()
            ->withSum('barangMasuks as total_masuk', 'jumlah_barang')
            ->withSum([
                'stokMovements as total_keluar' => function ($query) {
                    $query->where('tipe', 'keluar');
                },
            ], 'jumlah')
            ->get();
        $barangMasukQuery = BarangMasuk::with('barang')->latest('id_barang_masuk');

        if ($request->filled('tanggal_dari')) {
            $barangMasukQuery->whereDate('created_at', '>=', $request->tanggal_dari);
        }

        if ($request->filled('tanggal_sampai')) {
            $barangMasukQuery->whereDate('created_at', '<=', $request->tanggal_sampai);
        }

        $barangMasuks = $barangMasukQuery->get();

        return view('admin.stok', compact('barangs', 'barangMasuks'));
    }

    public function storeBarang(Request $request)
    {
        $request->validate([
            'nama_barang' => 'required|string|max:255',
            'satuan' => 'required|string|max:50',
            'stok_sedia' => 'nullable|integer|in:0',
        ]);

        Barang::create([
            'nama_barang' => trim($request->nama_barang),
            'satuan' => trim($request->satuan),
            'stok_sedia' => 0,
        ]);

        return back()->with('success', 'Barang ditambahkan');
    }

    public function stokMasuk(Request $request, Barang $barang)
    {
        $request->validate([
            'jumlah' => 'required|integer|min:1',
            'harga_satuan' => 'required_without:harga_persatuan|numeric|min:0|max:999999999.99',
            'harga_persatuan' => 'required_without:harga_satuan|numeric|min:0|max:999999999.99',
        ]);

        $hargaSatuan = (float) ($request->harga_satuan ?? $request->harga_persatuan);

        DB::transaction(function () use ($request, $barang, $hargaSatuan) {
            $barang = Barang::query()->lockForUpdate()->findOrFail($barang->id);

            BarangMasuk::create([
                'barang_id' => $barang->id,
                'nama_barang' => $barang->nama_barang,
                'jumlah_barang' => (int) $request->jumlah,
                'harga_persatuan' => $hargaSatuan,
            ]);

            $stokTersedia = (int) $barang->barangMasuks()->sum('sisa_jumlah');
            $barang->update(['stok_sedia' => $stokTersedia]);
        });

        return response()->json(['success' => true]);
    }

    public function stokKeluar(Request $request, Barang $barang)
    {
        $request->validate(['jumlah' => 'required|integer|min:1']);

        try {
            DB::transaction(function () use ($request, $barang) {
                $barang = Barang::query()->lockForUpdate()->findOrFail($barang->id);

                $totalStok = (int) $barang->barangMasuks()
                    ->where('sisa_jumlah', '>', 0)
                    ->lockForUpdate()
                    ->sum('sisa_jumlah');

                if ($totalStok < (int) $request->jumlah) {
                    throw ValidationException::withMessages([
                        'jumlah' => 'Stok tidak cukup untuk transaksi keluar.',
                    ]);
                }

                $remaining = (int) $request->jumlah;
                foreach ($barang->barangMasuks()
                    ->where('sisa_jumlah', '>', 0)
                    ->orderBy('created_at')
                    ->lockForUpdate()
                    ->cursor() as $masuk) {
                    if ($remaining <= 0) {
                        break;
                    }

                    $deduct = min($remaining, (int) $masuk->sisa_jumlah);
                    $masuk->decrement('sisa_jumlah', $deduct);
                    $remaining -= $deduct;
                }

                $stokTersedia = (int) $barang->barangMasuks()->sum('sisa_jumlah');
                $barang->update(['stok_sedia' => $stokTersedia]);

                StokMovement::create([
                    'barang_id' => $barang->id,
                    'jumlah' => (int) $request->jumlah,
                    'tipe' => 'keluar',
                    'keterangan' => 'Stok keluar FIFO',
                ]);
            });
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->validator->errors()->first('jumlah'),
            ], 422);
        }

        return response()->json(['success' => true]);
    }
}


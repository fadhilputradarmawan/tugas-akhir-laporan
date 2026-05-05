<?php

namespace Database\Seeders;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Database\Seeder;

class BarangSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriMap = Kategori::query()
            ->pluck('id', 'nama_kategori')
            ->toArray();

        $missingKategoriCount = 0;

        $barangs = [
            [
                'nama_barang' => 'Pulpen',
                'stok_sedia' => 150,
                'satuan' => 'pcs',
                'kategori_id' => $kategoriMap['Alat Tulis'] ?? null,
            ],
            [
                'nama_barang' => 'Kertas A4',
                'stok_sedia' => 500,
                'satuan' => 'lembar',
                'kategori_id' => $kategoriMap['Kertas'] ?? null,
            ],
            [
                'nama_barang' => 'Stapler',
                'stok_sedia' => 25,
                'satuan' => 'pcs',
                'kategori_id' => $kategoriMap['Peralatan Kantor'] ?? null,
            ],
            [
                'nama_barang' => 'Map Folder',
                'stok_sedia' => 80,
                'satuan' => 'pcs',
                'kategori_id' => $kategoriMap['Peralatan Kantor'] ?? null,
            ],
            [
                'nama_barang' => 'Penghapus',
                'stok_sedia' => 120,
                'satuan' => 'pcs',
                'kategori_id' => $kategoriMap['Alat Tulis'] ?? null,
            ],
        ];

        foreach ($barangs as $b) {
            if ($b['kategori_id'] === null) {
                $missingKategoriCount++;
                $this->command?->warn('Kategori tidak ditemukan untuk barang: ' . $b['nama_barang'] . '. kategori_id akan null.');
            }

            $barang = Barang::updateOrCreate(
                ['nama_barang' => $b['nama_barang']],
                $b
            );

            // Create BarangMasuk entry for initial stock
            \App\Models\BarangMasuk::firstOrCreate(
                [
                    'barang_id' => $barang->id,
                    'nama_barang' => $barang->nama_barang,
                ],
                [
                    'jumlah_barang' => $b['stok_sedia'],
                    'harga_persatuan' => 0,
                    'sisa_jumlah' => $b['stok_sedia'],
                ]
            );
        }

        $this->command?->info('Status seed barang: selesai.');
        $this->command?->info('Jumlah barang diproses: ' . count($barangs));
        $this->command?->info('Jumlah barang dengan kategori_id null: ' . $missingKategoriCount);
    }
}


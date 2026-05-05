<?php

namespace Database\Seeders;

use App\Models\Kategori;
use Illuminate\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama_kategori' => 'Alat Tulis'],
            ['nama_kategori' => 'Kertas'],
            ['nama_kategori' => 'Peralatan Kantor'],
        ];

        foreach ($kategoris as $k) {
            Kategori::firstOrCreate(['nama_kategori' => $k['nama_kategori']]);
        }
    }
}


<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriMakanan;

class KategoriMakananSeeder extends Seeder
{
    public function run(): void
    {
        $kategori = [
            ['nama_kategori' => 'Sarapan'],
            ['nama_kategori' => 'Makan Siang'],
            ['nama_kategori' => 'Makan Malam'],
            ['nama_kategori' => 'Snack'],
            ['nama_kategori' => 'Minuman'],
        ];

        foreach ($kategori as $item) {
            KategoriMakanan::create($item);
        }
    }
}
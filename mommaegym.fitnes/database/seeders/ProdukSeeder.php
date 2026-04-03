<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $produks = [
            // Minuman
            ['nama_produk' => 'Air Mineral', 'harga_produk' => 5000, 'stok_produk' => 100, 'kategori' => 'Minuman', 'gambar' => null],
            ['nama_produk' => 'Pocari Sweat', 'harga_produk' => 10000, 'stok_produk' => 50, 'kategori' => 'Minuman Isotonik', 'gambar' => null],
            ['nama_produk' => 'Red Bull', 'harga_produk' => 15000, 'stok_produk' => 30, 'kategori' => 'Minuman Berenergi', 'gambar' => null],
            ['nama_produk' => 'Kratingdaeng', 'harga_produk' => 8000, 'stok_produk' => 40, 'kategori' => 'Minuman Berenergi', 'gambar' => null],
            
            // Whey Protein
            ['nama_produk' => 'Muscle First', 'harga_produk' => 350000, 'stok_produk' => 20, 'kategori' => 'Whey Protein', 'gambar' => null],
            ['nama_produk' => 'L-Men', 'harga_produk' => 400000, 'stok_produk' => 15, 'kategori' => 'Whey Protein', 'gambar' => null],
            ['nama_produk' => 'Vectorlabs', 'harga_produk' => 450000, 'stok_produk' => 10, 'kategori' => 'Whey Protein', 'gambar' => null],
        ];

        foreach ($produks as $produk) {
            Produk::create($produk);
        }
        
        $this->command->info('Produk berhasil ditambahkan!');
    }
}
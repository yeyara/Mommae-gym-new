<?php

namespace Database\Seeders;

use App\Models\book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Bookseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        book::create([
            'kode_buku' => 'BK001',
            'judul_buku' => 'Di balik senja',
            'pengarang' => 'moh. Rifai',
            'penerbit' => 'Pena Nusantara',
            'tahun_terbit' => '2015-04-16',
            'cover_buku' => 'cover1.jpg',
            'kategori_id' => 1,
        ]);

        book::create([ 
            'kode_buku' => 'BK002',
            'judul_buku' => 'Alterego',
            'pengarang' => 'Zahra Ruhwani',
            'penerbit' => 'Pena Nusantara',
            'tahun_terbit' => '2015-04-16',
            'cover_buku' => 'cover1.jpg',
            'kategori_id' => 2,
        ]);
    }
}

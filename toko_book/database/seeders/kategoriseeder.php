<?php

namespace Database\Seeders;

use App\Models\kategori;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class kategoriseeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    Kategori::insert([
        ['nama_kategori' => 'Non fiksi'],
        ['nama_kategori' => 'fiksi'],
      ]);
}
}

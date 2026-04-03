<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class detail extends Model
{
       protected $table = 'detail';

    // Kolom yang boleh diisi (disesuaikan dengan struktur tabel kamu)
    protected $fillable = [
        'book_id',
        'stok',
        'harga',
    ];

    // Kalau kamu punya relasi ke tabel buku:
    public function book()
    {
        return $this->belongsTo(Book::class, 'book_id');
    }
}

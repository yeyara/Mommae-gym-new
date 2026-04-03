<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Paket extends Model
{
    protected $table = 'pakets';
    
    protected $fillable = [
        'nama_paket',
        'durasi_hari',
        'harga',
        'deskripsi'
    ];

    /**
     * Relasi ke transaksi
     */
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }
}
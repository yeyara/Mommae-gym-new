<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $table = 'penjualans';
    
    protected $fillable = [
        'produk_id',
        'user_id',
        'jumlah_produk',
        'tgl_transaksi',
        'total_harga'
    ];
    
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
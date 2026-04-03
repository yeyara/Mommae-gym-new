<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';
    
    protected $fillable = [
        'member_id',
        'paket_id',
        'user_id',
        'tgl_mulai',
        'tgl_akhir',
        'total_bayar',
        'status_member'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }

    public function paket()
    {
        return $this->belongsTo(Paket::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    protected $dates = ['tgl_mulai', 'tgl_akhir'];

public function getStatusMemberAttribute($value)
{
    if ($value == 'aktif' && $this->tgl_akhir < now()) {
        return 'expired';
    }
    return $value;
}
}
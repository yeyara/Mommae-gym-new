<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Member extends Model
{
    protected $table = 'members';
    
    protected $fillable = [
        'nama_member',
        'no_hp'
    ];

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function checkins()
    {
        return $this->hasMany(Checkin::class);
    }
}
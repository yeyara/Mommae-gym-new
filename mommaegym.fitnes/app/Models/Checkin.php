<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Checkin extends Model
{
    protected $table = 'checkins';
    
    protected $fillable = [
        'member_id',
        'nama_member',
        'no_hp',
        'tgl_masuk',
        'status_member',
        'keterangan'
    ];

    public function member()
    {
        return $this->belongsTo(Member::class);
    }
}
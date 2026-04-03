<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AktivitasLog extends Model
{
    protected $table = 'aktivitas_logs';
    
    protected $fillable = [
        'user_id',
        'nama_user',
        'role',
        'aktivitas',
        'keterangan',
        'ip_address'
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
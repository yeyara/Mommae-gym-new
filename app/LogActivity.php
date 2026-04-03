<?php

namespace App;

use App\Models\AktivitasLog;
use Illuminate\Support\Facades\Auth;

trait LogActivity
{
    protected function logActivity($aktivitas, $keterangan = null)
    {
        if (Auth::check()) {
            AktivitasLog::create([
                'user_id' => Auth::id(),
                'nama_user' => Auth::user()->name,
                'role' => Auth::user()->role,
                'aktivitas' => $aktivitas,
                'keterangan' => $keterangan,
                'ip_address' => request()->ip()
            ]);
        }
    }
}
<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AktivitasLog;
use App\Models\User;
use App\LogActivity;
use Carbon\Carbon;

class LaporanUserController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        $role = $request->get('role');
        
        // Data Log Aktivitas
        $logs = AktivitasLog::with('user')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->when($role, function($query, $role) {
                return $query->where('role', $role);
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Statistik Kasir
        $kasirAktif = User::where('role', 'kasir')
            ->where('status_users', 'aktif')
            ->count();
        $kasirNonaktif = User::where('role', 'kasir')
            ->where('status_users', 'nonaktif')
            ->count();
        $totalKasir = $kasirAktif + $kasirNonaktif;
        
        // Statistik Admin
        $adminAktif = User::where('role', 'admin')
            ->where('status_users', 'aktif')
            ->count();
        $adminNonaktif = User::where('role', 'admin')
            ->where('status_users', 'nonaktif')
            ->count();
        $totalAdmin = $adminAktif + $adminNonaktif;
        
        // Aktivitas Terbanyak
        $aktivitasTerbanyak = AktivitasLog::selectRaw('aktivitas, COUNT(*) as total')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->when($role, function($query, $role) {
                return $query->where('role', $role);
            })
            ->groupBy('aktivitas')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        $totalLogs = $logs->count();
        
        $this->logActivity('view_laporan_user', 'Owner melihat laporan user');
        
        return view('owner.laporan_user', compact(
            'logs',
            'kasirAktif',
            'kasirNonaktif',
            'totalKasir',
            'adminAktif',
            'adminNonaktif',
            'totalAdmin',
            'aktivitasTerbanyak',
            'totalLogs',
            'tanggal',
            'role'
        ));
    }
    
    public function export(Request $request)
    {
        $tanggal = $request->get('tanggal');
        $role = $request->get('role');
        
        $this->logActivity('export_laporan_user', 'Owner mengekspor laporan user');
        
        return back()->with('success', 'Export Excel/PDF akan segera hadir');
    }
}
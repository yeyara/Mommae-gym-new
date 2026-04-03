<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaksi;
use App\Models\User;
use App\LogActivity;

class DashboardController extends Controller
{
    use LogActivity;
    
    public function index()
    {
        $totalMember = Member::count();
        $memberAktif = Transaksi::where('status_member', 'aktif')
            ->where('tgl_akhir', '>=', now())
            ->distinct('member_id')
            ->count('member_id');
        $memberNonaktif = $totalMember - $memberAktif;
        
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::sum('total_bayar');
        
        $totalUser = User::count();
        $userAktif = User::where('status_users', 'aktif')->count();
        
        $this->logActivity('view_dashboard', 'Admin mengakses dashboard - Total Member: ' . $totalMember . ' (Aktif: ' . $memberAktif . ', Nonaktif: ' . $memberNonaktif . '), Total Transaksi: ' . $totalTransaksi . ', Total Pendapatan: Rp ' . number_format($totalPendapatan, 0, ',', '.'));
        
        return view('admin.dashboard', compact(
            'totalMember', 'memberAktif', 'memberNonaktif',
            'totalTransaksi', 'totalPendapatan',
            'totalUser', 'userAktif'
        ));
    }
}
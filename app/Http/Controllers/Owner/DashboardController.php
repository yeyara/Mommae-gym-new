<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaksi;
use App\Models\Penjualan;
use App\Models\Checkin;
use App\LogActivity;
use Carbon\Carbon;

class DashboardController extends Controller
{
    use LogActivity;
    
    public function index()
    {
        // Total Pendapatan (Membership + Produk)
        $totalPendapatanMembership = Transaksi::sum('total_bayar');
        $totalPendapatanProduk = Penjualan::sum('total_harga');
        $totalPendapatan = $totalPendapatanMembership + $totalPendapatanProduk;
        
        // Total Member
        $totalMember = Member::count();
        $memberAktif = Transaksi::where('status_member', 'aktif')
            ->where('tgl_akhir', '>=', now())
            ->distinct('member_id')
            ->count('member_id');
        $memberExpired = $totalMember - $memberAktif;
        
        // Total Transaksi
        $totalTransaksiMembership = Transaksi::count();
        $totalTransaksiProduk = Penjualan::count();
        $totalTransaksi = $totalTransaksiMembership + $totalTransaksiProduk;
        
        // Total Check-in Hari Ini
        $totalCheckinHariIni = Checkin::whereDate('tgl_masuk', today())->count();
        
        // Log aktivitas
        $this->logActivity('view_dashboard_owner', 'Owner melihat dashboard');
        
        return view('owner.dashboard', compact(
            'totalPendapatan',
            'totalPendapatanMembership',
            'totalPendapatanProduk',
            'totalMember',
            'memberAktif',
            'memberExpired',
            'totalTransaksi',
            'totalTransaksiMembership',
            'totalTransaksiProduk',
            'totalCheckinHariIni'
        ));
    }
}
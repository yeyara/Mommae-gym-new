<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaksi;
use App\Models\Checkin;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hariIni = Carbon::today();

        $totalPengunjungHariIni = Checkin::whereDate('tgl_masuk', $hariIni)->count();
        $membershipBaruHariIni = Transaksi::whereDate('created_at', $hariIni)->count();
        $renewHariIni = Transaksi::whereDate('created_at', $hariIni)->count();
        $checkinHariIni = $totalPengunjungHariIni;

        return view('kasir.dashboard', compact(
            'totalPengunjungHariIni',
            'membershipBaruHariIni',
            'renewHariIni',
            'checkinHariIni'
        ));
    }
}
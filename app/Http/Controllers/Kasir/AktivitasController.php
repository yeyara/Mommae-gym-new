<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checkin;
use App\Models\Transaksi;
use Carbon\Carbon;

class AktivitasController extends Controller
{
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal', Carbon::today());
        
        // Ambil check-in berdasarkan tanggal
        $checkins = Checkin::whereDate('tgl_masuk', $tanggal)
                    ->latest()
                    ->get()
                    ->map(function($item) {
                        return [
                            'id' => $item->id,
                            'waktu' => $item->tgl_masuk,
                            'member' => $item->nama_member,
                            'no_hp' => $item->no_hp,
                            'aktivitas' => 'Check-in',
                            'tipe' => 'checkin',
                            'status' => $item->status_member,
                            'keterangan' => $item->keterangan
                        ];
                    });

        // Ambil transaksi berdasarkan tanggal
        $transaksis = Transaksi::with('member', 'paket')
                    ->whereDate('created_at', $tanggal)
                    ->latest()
                    ->get()
                    ->map(function($item) {
                        return [
                            'id' => $item->id,
                            'waktu' => $item->created_at,
                            'member' => $item->member->nama_member ?? '-',
                            'no_hp' => $item->member->no_hp ?? '-',
                            'aktivitas' => 'Transaksi ' . ($item->paket->nama_paket ?? 'Membership'),
                            'tipe' => 'transaksi',
                            'status' => $item->status_member,
                            'total' => $item->total_bayar
                        ];
                    });

        // Gabung dan urutkan
        $semuaAktivitas = $checkins->concat($transaksis)
                          ->sortByDesc('waktu')
                          ->values();

        return view('kasir.aktivitas', compact('semuaAktivitas', 'tanggal'));
    }
}
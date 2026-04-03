<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checkin;
use App\Models\Member;
use App\LogActivity;
use Carbon\Carbon;

class LaporanCheckinController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        
        // Total Kunjungan Hari Ini
        $totalKunjunganHariIni = Checkin::whereDate('tgl_masuk', today())->count();
        
        // Statistik Jam Sibuk (per jam)
        $jamSibuk = Checkin::selectRaw('HOUR(tgl_masuk) as jam, COUNT(*) as total')
            ->whereDate('tgl_masuk', $tanggal ?? today())
            ->groupBy('jam')
            ->orderBy('total', 'desc')
            ->first();
        
        $jamSibukLabel = $jamSibuk ? $jamSibuk->jam . ':00' : '-';
        $jamSibukTotal = $jamSibuk ? $jamSibuk->total : 0;
        
        // Member Paling Sering Datang
        $memberTeratas = Checkin::with('member')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('tgl_masuk', $tanggal);
            })
            ->selectRaw('member_id, COUNT(*) as total_kunjungan, MAX(tgl_masuk) as terakhir')
            ->groupBy('member_id')
            ->orderBy('total_kunjungan', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->member_id,
                    'nama_member' => $item->member->nama_member ?? '-',
                    'no_hp' => $item->member->no_hp ?? '-',
                    'total_kunjungan' => $item->total_kunjungan,
                    'terakhir' => Carbon::parse($item->terakhir)->format('d/m/Y H:i')
                ];
            });
        
        $this->logActivity('view_laporan_checkin', 'Owner melihat laporan check-in');
        
        return view('owner.laporan_checkin', compact(
            'totalKunjunganHariIni',
            'jamSibukLabel',
            'jamSibukTotal',
            'memberTeratas',
            'tanggal'
        ));
    }
    
    public function export(Request $request)
    {
        $this->logActivity('export_laporan_checkin', 'Owner mengekspor laporan check-in');
        return back()->with('success', 'Export sedang dalam pengembangan');
    }
}
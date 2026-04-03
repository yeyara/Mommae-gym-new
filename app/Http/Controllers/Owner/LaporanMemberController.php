<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaksi;
use App\Models\Paket;
use App\LogActivity;
use Carbon\Carbon;

class LaporanMemberController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $status = $request->get('status');
        $tanggal = $request->get('tanggal');
        
        // Daftar Member
        $members = Member::all();
        $semuaMember = [];
        
        foreach ($members as $member) {
            $transaksi = Transaksi::where('member_id', $member->id)
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->latest()
                ->first();
            
            if ($transaksi) {
                $memberStatus = 'Aktif';
                $expiredDate = Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y');
                $paket = $transaksi->paket->nama_paket;
            } else {
                $memberStatus = 'Expired';
                $expiredDate = '-';
                $paket = '-';
            }
            
            // Filter status
            if ($status && $memberStatus != ucfirst($status)) {
                continue;
            }
            
            $semuaMember[] = [
                'id' => $member->id,
                'nama_member' => $member->nama_member,
                'no_hp' => $member->no_hp,
                'paket' => $paket,
                'expired' => $expiredDate,
                'status' => $memberStatus
            ];
        }
        
        // Transaksi Membership
        $transaksiMembership = Transaksi::with('member', 'paket', 'user')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->latest()
            ->get();
        
        $this->logActivity('view_laporan_member', 'Owner melihat laporan member');
        
        return view('owner.laporan_member', compact('semuaMember', 'transaksiMembership'));
    }
    
    public function detail($id)
    {
        $transaksi = Transaksi::with('member', 'paket', 'user')->findOrFail($id);
        
        return response()->json([
            'id' => $transaksi->id,
            'waktu' => Carbon::parse($transaksi->created_at)->format('d/m/Y H:i:s'),
            'member' => $transaksi->member->nama_member ?? '-',
            'paket' => $transaksi->paket->nama_paket ?? '-',
            'total' => 'Rp ' . number_format($transaksi->total_bayar, 0, ',', '.'),
            'kasir' => $transaksi->user->name ?? '-'
        ]);
    }
    
    public function export(Request $request)
    {
        $this->logActivity('export_laporan_member', 'Owner mengekspor laporan member');
        return back()->with('success', 'Export sedang dalam pengembangan');
    }
}
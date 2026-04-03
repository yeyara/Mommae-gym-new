<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaksi;
use App\Models\Checkin;
use App\Models\Paket; // TAMBAHKAN INI
use Carbon\Carbon;
use App\LogActivity;

class CheckinController extends Controller
{
    use LogActivity;
    
    public function index()
    {
        $memberAktifSekarang = Checkin::whereDate('tgl_masuk', today())
            ->where('status_member', 'aktif')
            ->count();
        
        $kapasitas = 50;
        $sisaKapasitas = $kapasitas - $memberAktifSekarang;
        
        // Ambil semua member
        $members = Member::all();
        $semuaMember = [];
        $totalAktif = 0;
        $totalExpired = 0;
        
        foreach ($members as $member) {
            $transaksi = Transaksi::where('member_id', $member->id)
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->latest()
                ->first();
            
            if ($transaksi) {
                $status = 'Aktif';
                $totalAktif++;
                $expiredDate = \Carbon\Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y');
                $paket = $transaksi->paket->nama_paket;
            } else {
                $status = 'Expired';
                $totalExpired++;
                $expiredDate = '-';
                $paket = '-';
            }
            
            $semuaMember[] = [
                'id' => $member->id,
                'nama_member' => $member->nama_member,
                'no_hp' => $member->no_hp,
                'paket' => $paket,
                'expired' => $expiredDate,
                'status' => $status
            ];
        }
        
        // Ambil semua paket untuk modal perpanjang
        $pakets = Paket::all(); // TAMBAHKAN INI
        
        return view('kasir.checkin', compact(
            'memberAktifSekarang',
            'kapasitas',
            'sisaKapasitas',
            'semuaMember',
            'totalAktif',
            'totalExpired',
            'pakets' // TAMBAHKAN INI
        ));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id'
        ]);
        
        $member = Member::find($request->member_id);
        
        // Cek transaksi aktif
        $transaksiAktif = Transaksi::where('member_id', $member->id)
            ->where('status_member', 'aktif')
            ->where('tgl_akhir', '>=', now())
            ->first();
        
        if (!$transaksiAktif) {
            return response()->json([
                'success' => false,
                'message' => 'Membership tidak aktif. Silakan perpanjang terlebih dahulu.'
            ]);
        }
        
        // Cek kapasitas
        $memberAktifSekarang = Checkin::whereDate('tgl_masuk', today())
            ->where('status_member', 'aktif')
            ->count();
        
        if ($memberAktifSekarang >= 50) {
            return response()->json([
                'success' => false,
                'message' => 'Gym sedang penuh (50/50). Silakan coba nanti.'
            ]);
        }
        
        // Cek paket
        $paket = $transaksiAktif->paket;
        $durasiHari = $paket->durasi_hari;
        
        $jumlahCheckinHariIni = Checkin::where('member_id', $member->id)
            ->whereDate('tgl_masuk', today())
            ->count();
        
        if ($durasiHari == 1) {
            if ($jumlahCheckinHariIni >= 1) {
                return response()->json([
                    'success' => false,
                    'message' => 'Paket harian sudah digunakan hari ini. Silakan beli paket baru.'
                ]);
            }
        } else {
            if ($jumlahCheckinHariIni >= 2) {
                return response()->json([
                    'success' => false,
                    'message' => 'Kuota check-in hari ini sudah habis (maksimal 2x sehari).'
                ]);
            }
        }
        
        // Simpan check-in
        $checkin = new Checkin();
        $checkin->member_id = $member->id;
        $checkin->nama_member = $member->nama_member;
        $checkin->no_hp = $member->no_hp;
        $checkin->tgl_masuk = now();
        $checkin->status_member = 'aktif';
        $checkin->keterangan = 'Check-in berhasil. ' . ($durasiHari == 1 ? 'Paket harian' : 'Paket ' . $paket->nama_paket);
        $checkin->save();
        
        // LOG AKTIVITAS
        $this->logActivity('checkin', 'Check-in member: ' . $member->nama_member . ' - Paket: ' . $paket->nama_paket);
        
        // Hitung ulang member aktif
        $memberAktifBaru = Checkin::whereDate('tgl_masuk', today())
            ->where('status_member', 'aktif')
            ->count();
        
        return response()->json([
            'success' => true,
            'message' => 'Check-in berhasil! Selamat berolahraga, ' . $member->nama_member,
            'member_aktif' => $memberAktifBaru
        ]);
    }
    
    public function search(Request $request)
    {
        $term = $request->get('q');
        
        $members = Member::where('nama_member', 'LIKE', "%{$term}%")
            ->orWhere('no_hp', 'LIKE', "%{$term}%")
            ->limit(10)
            ->get();
        
        $result = [];
        foreach ($members as $member) {
            $transaksiAktif = Transaksi::where('member_id', $member->id)
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->first();
            
            $result[] = [
                'id' => $member->id,
                'nama_member' => $member->nama_member,
                'no_hp' => $member->no_hp,
                'status' => $transaksiAktif ? 'Aktif' : 'Tidak Aktif',
                'expired' => $transaksiAktif ? \Carbon\Carbon::parse($transaksiAktif->tgl_akhir)->format('d/m/Y') : '-',
                'paket' => $transaksiAktif && $transaksiAktif->paket ? $transaksiAktif->paket->nama_paket : '-'
            ];
        }
        
        return response()->json($result);
    }
}
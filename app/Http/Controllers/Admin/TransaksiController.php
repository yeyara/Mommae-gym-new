<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Penjualan;
use App\LogActivity;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->tanggal;
        $jenis = $request->jenis;
        
        $transaksiMembership = collect();
        $transaksiProduk = collect();
        
        if (!$jenis || $jenis == 'membership') {
            $transaksiMembership = Transaksi::with('member', 'paket', 'user')
                ->when($tanggal, function($query, $tanggal) {
                    return $query->whereDate('created_at', $tanggal);
                })
                ->latest()
                ->get();
        }
        
        if (!$jenis || $jenis == 'produk') {
            $transaksiProduk = Penjualan::with('produk', 'user')
                ->when($tanggal, function($query, $tanggal) {
                    return $query->whereDate('created_at', $tanggal);
                })
                ->latest()
                ->get();
        }
        
        $filterInfo = [];
        if ($tanggal) $filterInfo[] = 'tanggal: ' . Carbon::parse($tanggal)->format('d/m/Y');
        if ($jenis) $filterInfo[] = 'jenis transaksi: ' . ($jenis == 'membership' ? 'Membership' : 'Penjualan Produk');
        
        $this->logActivity('view_transaksi', 'Admin melihat laporan transaksi' . (count($filterInfo) > 0 ? ' (Filter: ' . implode(', ', $filterInfo) . ')' : ''));
        
        return view('admin.transaksi.index', compact('transaksiMembership', 'transaksiProduk'));
    }
    
    public function detail($id, Request $request)
    {
        $tipe = $request->get('tipe');
        
        if ($tipe == 'membership') {
            $transaksi = Transaksi::with('member', 'paket', 'user')->findOrFail($id);
            
            return response()->json([
                'id' => $transaksi->id,
                'waktu' => Carbon::parse($transaksi->created_at)->format('d/m/Y H:i:s'),
                'member' => $transaksi->member->nama_member ?? '-',
                'no_hp' => $transaksi->member->no_hp ?? '-',
                'paket' => $transaksi->paket->nama_paket ?? '-',
                'durasi' => ($transaksi->paket->durasi_hari ?? 0) . ' hari',
                'masa_aktif' => Carbon::parse($transaksi->tgl_mulai)->format('d/m/Y') . ' - ' . Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y'),
                'total' => 'Rp ' . number_format($transaksi->total_bayar, 0, ',', '.'),
                'status' => $transaksi->status_member,
                'kasir' => $transaksi->user->name ?? '-',
                'keterangan' => 'Transaksi membership untuk member ' . ($transaksi->member->nama_member ?? '-')
            ]);
        } else {
            $penjualan = Penjualan::with('produk', 'user')->findOrFail($id);
            
            return response()->json([
                'produk' => $penjualan->produk->nama_produk ?? '-',
                'jumlah' => $penjualan->jumlah_produk,
                'total' => 'Rp ' . number_format($penjualan->total_harga, 0, ',', '.'),
                'waktu' => Carbon::parse($penjualan->created_at)->format('d/m/Y H:i:s'),
                'kasir' => $penjualan->user->name ?? '-'
            ]);
        }
    }
}
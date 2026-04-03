<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Produk;
use App\LogActivity;
use Carbon\Carbon;

class LaporanPenjualanController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        $produkId = $request->get('produk_id');
        
        $transaksiProduk = Penjualan::with('produk', 'user')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->when($produkId, function($query, $produkId) {
                return $query->where('produk_id', $produkId);
            })
            ->latest()
            ->get();
        
        $produks = Produk::all();
        
        $this->logActivity('view_laporan_penjualan', 'Owner melihat laporan penjualan produk');
        
        return view('owner.laporan_penjualan', compact('transaksiProduk', 'produks'));
    }
    
    public function detailProduk($id)
    {
        $penjualan = Penjualan::with('produk', 'user')->findOrFail($id);
        
        return response()->json([
            'id' => $penjualan->id,
            'waktu' => Carbon::parse($penjualan->created_at)->format('d/m/Y H:i:s'),
            'produk' => $penjualan->produk->nama_produk ?? '-',
            'kategori' => $penjualan->produk->kategori ?? '-',
            'harga' => 'Rp ' . number_format($penjualan->produk->harga_produk ?? 0, 0, ',', '.'),
            'jumlah' => $penjualan->jumlah_produk,
            'total' => 'Rp ' . number_format($penjualan->total_harga, 0, ',', '.'),
            'kasir' => $penjualan->user->name ?? '-'
        ]);
    }
    
    public function export(Request $request)
    {
        $this->logActivity('export_laporan_penjualan', 'Owner mengekspor laporan penjualan');
        return back()->with('success', 'Export sedang dalam pengembangan');
    }
}
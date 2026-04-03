<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Penjualan;
use Illuminate\Support\Facades\Auth;
use App\LogActivity; // TAMBAHKAN

class PenjualanController extends Controller
{
    use LogActivity; // TAMBAHKAN
    
    /**
     * Halaman utama produk
     */
    public function index()
    {
        $produks = Produk::all();
        
        // Keranjang dari session
        $cart = session()->get('cart_produk', []);
        $totalCart = count($cart);
        
        return view('kasir.produk', compact('produks', 'cart', 'totalCart'));
    }
    
    /**
     * Tambah produk ke keranjang
     */
    public function addToCart(Request $request)
    {
        $produk = Produk::find($request->produk_id);
        
        if (!$produk) {
            return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan']);
        }
        
        $cart = session()->get('cart_produk', []);
        
        if (isset($cart[$produk->id])) {
            $cart[$produk->id]['quantity']++;
        } else {
            $cart[$produk->id] = [
                'id' => $produk->id,
                'nama' => $produk->nama_produk,
                'harga' => $produk->harga_produk,
                'quantity' => 1,
                'stok' => $produk->stok_produk
            ];
        }
        
        session()->put('cart_produk', $cart);
        
        $totalCart = count($cart);
        
        return response()->json([
            'success' => true,
            'total' => $totalCart,
            'message' => 'Produk ditambahkan ke keranjang'
        ]);
    }
    
    /**
     * Hapus produk dari keranjang
     */
    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart_produk', []);
        
        if (isset($cart[$request->produk_id])) {
            unset($cart[$request->produk_id]);
            session()->put('cart_produk', $cart);
        }
        
        $totalCart = count($cart);
        
        return response()->json([
            'success' => true,
            'total' => $totalCart
        ]);
    }
    /**
 * Update quantity produk di keranjang
 */
public function updateCart(Request $request)
{
    $cart = session()->get('cart_produk', []);
    
    if (isset($cart[$request->produk_id])) {
        $newQuantity = $cart[$request->produk_id]['quantity'] + $request->quantity;
        
        // Minimal quantity 1
        if ($newQuantity >= 1) {
            $cart[$request->produk_id]['quantity'] = $newQuantity;
        } else {
            // Jika quantity 0, hapus produk
            unset($cart[$request->produk_id]);
        }
        
        session()->put('cart_produk', $cart);
        
        return response()->json(['success' => true]);
    }
    
    return response()->json(['success' => false, 'message' => 'Produk tidak ditemukan']);
}
 
    public function showCheckout()
    {
        $cart = session()->get('cart_produk', []);
        
        if (empty($cart)) {
            return redirect()->route('kasir.produk')->with('error', 'Keranjang kosong');
        }
        
        $totalHarga = 0;
        foreach ($cart as $item) {
            $totalHarga += $item['harga'] * $item['quantity'];
        }
        
        return view('kasir.modal_pembayaran_produk', compact('cart', 'totalHarga'));
    }
    
    public function processCheckout(Request $request)
{
    $request->validate([
        'jumlah_bayar' => 'required|numeric|min:0'
    ]);
    
    $cart = session()->get('cart_produk', []);
    
    if (empty($cart)) {
        return redirect()->route('kasir.produk')->with('error', 'Keranjang kosong');
    }
    
    $penjualanItems = [];
    $totalHarga = 0;
    $produkNamaList = [];
    
    foreach ($cart as $item) {
        $produk = Produk::find($item['id']);
        
        if (!$produk) {
            return redirect()->route('kasir.produk')->with('error', 'Produk tidak ditemukan');
        }
        
        $produkNamaList[] = $produk->nama_produk . ' x' . $item['quantity'];
        
        if ($produk->stok_produk < $item['quantity']) {
            return redirect()->route('kasir.produk')->with('error', 'Stok ' . $produk->nama_produk . ' tidak mencukupi');
        }
        
        $subtotal = $item['harga'] * $item['quantity'];
        $totalHarga += $subtotal;
        
        // Kurangi stok - CARA 1
        $produk->stok_produk -= $item['quantity'];
        $produk->save();
        
        // Atau CARA 2 (alternatif)
        // Produk::where('id', $item['id'])->decrement('stok_produk', $item['quantity']);
        
        // Simpan penjualan
        $penjualan = Penjualan::create([
            'produk_id' => $item['id'],
            'user_id' => Auth::id(),
            'jumlah_produk' => $item['quantity'],
            'tgl_transaksi' => now(),
            'total_harga' => $subtotal
        ]);
        
        $penjualanItems[] = $penjualan;
    }
    
    // LOG AKTIVITAS
    $produkNama = implode(', ', $produkNamaList);
    $this->logActivity('transaksi_produk', 'Penjualan produk: ' . $produkNama . ' - Total Rp ' . number_format($totalHarga, 0, ',', '.'));
    
    $kembalian = $request->jumlah_bayar - $totalHarga;
    
    session(['penjualan_data' => [
        'items' => $penjualanItems,
        'total_harga' => $totalHarga,
        'jumlah_bayar' => $request->jumlah_bayar,
        'kembalian' => $kembalian,
        'tanggal' => now(),
        'kasir' => Auth::user()->name
    ]]);
    
    session()->forget('cart_produk');
    
    return redirect()->route('kasir.produk.cetak.struk');
}
    
    /**
     * Cetak struk penjualan
     */
    public function cetakStruk()
    {
        $data = session('penjualan_data');
        
        if (!$data) {
            return redirect()->route('kasir.produk');
        }
        
        // LOG AKTIVITAS
        $this->logActivity('cetak_struk', 'Mencetak struk penjualan produk - Total Rp ' . number_format($data['total_harga'], 0, ',', '.'));
        
        return view('kasir.cetak_struk_produk', $data);
    }
}
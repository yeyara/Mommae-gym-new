<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Paket;
use App\Models\Cart;
use App\Models\Member;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use App\LogActivity; // TAMBAHKAN

class MembershipController extends Controller
{
    use LogActivity; // TAMBAHKAN
    
    /**
     * Halaman utama membership (paket + keranjang)
     */
    public function index()
    {
        // Ambil semua paket
        $pakets = Paket::all();
        
        // Hitung jumlah member aktif per paket
        foreach ($pakets as $paket) {
            $paket->jumlah_aktif = $paket->transaksis()
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->count();
        }
        
        // Ambil keranjang untuk user yang login
        $carts = Cart::with('paket')
            ->where('user_id', Auth::id())
            ->whereNull('session_id')
            ->get();
            
        $totalCart = $carts->sum('quantity');
        
        return view('kasir.membership_paket', compact('pakets', 'carts', 'totalCart'));
    }
    
    /**
     * Tambah item ke keranjang
     */
    public function addToCart(Request $request)
    {
        $paketId = $request->paket_id;
        
        // Cek apakah sudah ada di keranjang
        $cart = Cart::where('user_id', Auth::id())
            ->where('paket_id', $paketId)
            ->whereNull('session_id')
            ->first();
            
        if ($cart) {
            // Jika sudah ada, tambah quantity
            $cart->increment('quantity');
        } else {
            // Jika belum, buat baru
            Cart::create([
                'user_id' => Auth::id(),
                'paket_id' => $paketId,
                'quantity' => 1
            ]);
        }
        
        // Hitung total cart
        $total = Cart::where('user_id', Auth::id())
            ->whereNull('session_id')
            ->sum('quantity');
        
        return response()->json([
            'success' => true,
            'total' => $total,
            'message' => 'Paket ditambahkan ke keranjang'
        ]);
    }

    /**
     * Menampilkan halaman input data member
     */
    public function showCheckout(Request $request)
    {
        if ($request->get('step') == 'member') {
            $carts = Cart::with('paket')
                ->where('user_id', Auth::id())
                ->whereNull('session_id')
                ->get();
                
            $totalHarga = $carts->sum(function($cart) {
                return $cart->paket->harga * $cart->quantity;
            });
            
            $pakets = Paket::all();
            
            return view('kasir.modal_input_member', compact('carts', 'totalHarga', 'pakets'));
        }
        
        // Jika bukan step member, kembali ke halaman paket
        return redirect()->route('kasir.membership.paket');
    }

    public function processCheckout(Request $request)
    {
        $request->validate([
            'nama_member' => 'required',
            'no_hp' => 'required',
            'paket_id' => 'required|array',
            'paket_id.*' => 'exists:pakets,id'
        ]);
        
        // Cek apakah member sudah ada
        $member = Member::firstOrCreate(
            ['no_hp' => $request->no_hp],
            ['nama_member' => $request->nama_member]
        );
        
        if ($member->nama_member != $request->nama_member) {
            $member->update(['nama_member' => $request->nama_member]);
        }
        
        $transaksis = [];
        $totalBayar = 0;
        
        // Proses transaksi untuk setiap paket
        foreach ($request->paket_id as $paketId) {
            $paket = Paket::find($paketId);
            
            if ($paket) {
                $transaksi = new Transaksi();
                $transaksi->member_id = $member->id;
                $transaksi->paket_id = $paketId;
                $transaksi->user_id = Auth::id();
                $transaksi->tgl_mulai = now();
                $transaksi->tgl_akhir = now()->addDays($paket->durasi_hari);
                $transaksi->total_bayar = $paket->harga;
                $transaksi->status_member = 'aktif';
                $transaksi->save();
                
                $transaksis[] = $transaksi;
                $totalBayar += $paket->harga;
            }
        }
        
        // Hapus keranjang
        Cart::where('user_id', Auth::id())->whereNull('session_id')->delete();
        
        // LOG AKTIVITAS - TAMBAHKAN
        $paketNama = implode(', ', Paket::whereIn('id', $request->paket_id)->pluck('nama_paket')->toArray());
        $this->logActivity('transaksi_membership', 'Transaksi membership untuk member ' . $member->nama_member . ' dengan paket: ' . $paketNama . ' - Total Rp ' . number_format($totalBayar, 0, ',', '.'));
        
        // Simpan data untuk pop up pembayaran
        session([
            'transaksi_data' => [
                'member' => $member,
                'transaksis' => $transaksis,
                'total_bayar' => $totalBayar,
                'tanggal' => now()
            ]
        ]);
        
        return redirect()->route('kasir.membership.pembayaran');
    }
    
    /**
     * Hapus item dari keranjang
     */
    public function removeFromCart(Request $request)
    {
        Cart::where('user_id', Auth::id())
            ->where('id', $request->cart_id)
            ->whereNull('session_id')
            ->delete();
            
        $total = Cart::where('user_id', Auth::id())
            ->whereNull('session_id')
            ->sum('quantity');
        
        return response()->json([
            'success' => true,
            'total' => $total
        ]);
    }

    /**
     * Update quantity keranjang
     */
    public function updateCart(Request $request)
    {
        $cart = Cart::where('user_id', Auth::id())
            ->where('id', $request->cart_id)
            ->whereNull('session_id')
            ->first();
            
        if ($cart) {
            $cart->update(['quantity' => $request->quantity]);
        }
        
        $total = Cart::where('user_id', Auth::id())
            ->whereNull('session_id')
            ->sum('quantity');
        
        return response()->json([
            'success' => true,
            'total' => $total
        ]);
    }

    public function showPembayaran()
    {
        $data = session('transaksi_data');
        
        if (!$data) {
            return redirect()->route('kasir.membership.paket');
        }
        
        return view('kasir.modal_pembayaran', $data);
    }

    public function prosesPembayaran(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required',
            'jumlah_bayar' => 'required|numeric'
        ]);
        
        $data = session('transaksi_data');
        
        if (!$data) {
            return redirect()->route('kasir.membership.paket');
        }
        
        // Simpan data pembayaran (bisa ditambah tabel pembayaran nanti)
        session(['pembayaran_data' => [
            'metode' => $request->metode_pembayaran,
            'jumlah_bayar' => $request->jumlah_bayar,
            'kembalian' => $request->jumlah_bayar - $data['total_bayar']
        ]]);
        
        return redirect()->route('kasir.membership.cetak.struk', ['id' => $data['member']->id]);
    }

    /**
     * Cetak struk pembayaran
     */
    public function cetakStruk($id)
    {
        $data = session('transaksi_data');
        $pembayaran = session('pembayaran_data');
        
        if (!$data) {
            return redirect()->route('kasir.membership.paket');
        }
        
        // LOG AKTIVITAS
        $this->logActivity('cetak_struk', 'Mencetak struk untuk member ' . $data['member']->nama_member);
        
        return view('kasir.cetak_struk', [
            'member' => $data['member'],
            'transaksis' => $data['transaksis'],
            'total_bayar' => $data['total_bayar'],
            'pembayaran' => $pembayaran
        ]);
    }

    /**
     * Cetak kartu member
     */
    public function cetakKartu($id)
    {
        $member = Member::with(['transaksis.paket'])->findOrFail($id);
        $transaksis = $member->transaksis()->where('status_member', 'aktif')->latest()->get();
        
        // LOG AKTIVITAS
        $this->logActivity('cetak_kartu', 'Mencetak kartu member untuk ' . $member->nama_member);
        
        return view('kasir.cetak_kartu', compact('member', 'transaksis'));
    }

    public function renew(Request $request)
{
    $request->validate([
        'member_id' => 'required|exists:members,id',
        'paket_id' => 'required|exists:pakets,id'
    ]);
    
    $member = Member::find($request->member_id);
    $paket = Paket::find($request->paket_id);
    
    // Buat transaksi baru (perpanjang)
    $transaksi = new Transaksi();
    $transaksi->member_id = $member->id;
    $transaksi->paket_id = $paket->id;
    $transaksi->user_id = Auth::id();
    $transaksi->tgl_mulai = now();
    $transaksi->tgl_akhir = now()->addDays($paket->durasi_hari);
    $transaksi->total_bayar = $paket->harga;
    $transaksi->status_member = 'aktif';
    $transaksi->save();
    
    // LOG AKTIVITAS
    $this->logActivity('renew_membership', 'Perpanjang membership member: ' . $member->nama_member . ' dengan paket: ' . $paket->nama_paket);
    
    // Simpan data untuk pop up pembayaran (sama seperti transaksi baru)
    session([
        'transaksi_data' => [
            'member' => $member,
            'transaksis' => [$transaksi],
            'total_bayar' => $paket->harga,
            'tanggal' => now()
        ]
    ]);
    
    // Redirect ke halaman pembayaran
    return redirect()->route('kasir.membership.pembayaran');
}
}
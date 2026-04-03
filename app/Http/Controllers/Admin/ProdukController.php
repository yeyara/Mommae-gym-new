<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Produk;
use App\LogActivity;

class ProdukController extends Controller
{
    use LogActivity;
    
    public function index()
    {
        $produks = Produk::all();
        return view('admin.produk.index', compact('produks'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kategori' => 'required',
            'harga_produk' => 'required|numeric|min:0',
            'stok_produk' => 'required|numeric|min:0',
        ]);
        
        $produk = Produk::create($request->all());
        $this->logActivity('create_produk', 'Menambahkan produk baru: ' . $produk->nama_produk . ' (Kategori: ' . $produk->kategori . ', Stok: ' . $produk->stok_produk . ', Harga: Rp ' . number_format($produk->harga_produk, 0, ',', '.') . ')');
        
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan');
    }
    
    public function update(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);
        $oldNama = $produk->nama_produk;
        $oldKategori = $produk->kategori;
        $oldHarga = $produk->harga_produk;
        
        $produk->update($request->only('nama_produk', 'kategori', 'harga_produk'));
        
        $changes = [];
        if ($oldNama != $produk->nama_produk) $changes[] = 'nama: ' . $oldNama . ' → ' . $produk->nama_produk;
        if ($oldKategori != $produk->kategori) $changes[] = 'kategori: ' . $oldKategori . ' → ' . $produk->kategori;
        if ($oldHarga != $produk->harga_produk) $changes[] = 'harga: Rp ' . number_format($oldHarga, 0, ',', '.') . ' → Rp ' . number_format($produk->harga_produk, 0, ',', '.');
        
        $this->logActivity('update_produk', 'Mengupdate produk: ' . $produk->nama_produk . ' (' . implode(', ', $changes) . ')');
        
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diupdate');
    }
    
    public function tambahStok(Request $request, $id)
    {
        $request->validate([
            'jumlah_stok' => 'required|numeric|min:1',
        ]);
        
        $produk = Produk::findOrFail($id);
        $stokLama = $produk->stok_produk;
        $produk->stok_produk += $request->jumlah_stok;
        $produk->save();
        
        $this->logActivity('tambah_stok', 'Menambah stok produk: ' . $produk->nama_produk . ' sebanyak ' . $request->jumlah_stok . ' unit (Stok lama: ' . $stokLama . ' → Stok baru: ' . $produk->stok_produk . ')');
        
        return redirect()->route('admin.produk.index')->with('success', 'Stok berhasil ditambahkan');
    }
    
    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $this->logActivity('delete_produk', 'Menghapus produk: ' . $produk->nama_produk . ' (Kategori: ' . $produk->kategori . ', Stok: ' . $produk->stok_produk . ', Harga: Rp ' . number_format($produk->harga_produk, 0, ',', '.') . ')');
        $produk->delete();
        
        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
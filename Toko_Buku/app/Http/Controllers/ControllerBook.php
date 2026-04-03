<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use App\Models\Detail;
use App\Models\kategori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ControllerBook extends Controller
{
    public function showBook() 
    {
        $book = Book::all();
        return view('books.book', compact('book'));
    }

    public function edit($id)
    {
        // 1. Ambil data Book utama berdasarkan ID
        // Metode with(['detail']) akan secara otomatis memuat (eager load) data 
        // dari tabel 'details' yang berelasi.
        $book = Book::with(['detail', 'kategori'])
            ->findOrFail($id);
            
        // Catatan: Jika Anda tidak punya relasi 'kategori' di model Book, 
        // Anda bisa mengambil nama kategori dari $book->kategori_id

        // 2. Ambil semua data Kategori untuk dropdown pada formulir edit
        $kategori = Kategori::all();

        // 3. Kirim data ke view untuk ditampilkan di formulir edit
        return view('rincians.edit', [
            'book' => $book,
            'kategori' => $kategori,
        ]);
    }

    public function show($id) 
    {
        $book = Book::findorFail($id);
        return view('rincians.rincian', compact('book'));
    }

    public function detailbuku($id) 
    {
        $book = Book::findorFail($id);
        return view('kasir.detailbuku', compact('book'));
    }
    

    public function createold() 
{
    // $categories = Kategori::all();
    // return view('books.create', compact('categories'));
    
    return view('books.create');
}

public function detail()
{
    $detail = Detail::with('book')->get(); // mengambil semua detail beserta bukunya
    $book = Book::find(1); // contoh, mengambil buku dengan id 1
    return view('details.detail', compact('detail', 'book'));
}

    public function book()
{  
    $book = Book::all();
    return view('books.book', compact('book'));
}

public function store(Request $request)
{
    // Validasi data (HARUS MENAMBAHKAN VALIDASI UNTUK STOK DAN HARGA)
    $validatedData = $request->validate([
        'kode_buku' => 'required|string|max:255|unique:book,kode_buku',
        'judul_buku' => 'required|string|max:255',
        'penerbit' => 'required|string|max:255',
        'pengarang' => 'required|string|max:255',
        'tahun_terbit' => 'required|date',
        'kategori_id' => 'required|exists:kategori,id',
        'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);
    
    // 1. Simpan data Book
    $book = new Book;
    // ... (penyimpanan kolom Book)
    $book->kode_buku = $validatedData['kode_buku'];
    $book->judul_buku = $validatedData['judul_buku'];
    $book->penerbit = $validatedData['penerbit'];
    $book->pengarang = $validatedData['pengarang'];
    $book->tahun_terbit = $validatedData['tahun_terbit'];
    $book->kategori_id = $validatedData['kategori_id'];
    
    if ($request->hasFile('cover_buku')) {
        $path = $request->file('cover_buku')->store('covers', 'public');
        $book->cover_buku = basename($path);
    }

    $book->save(); 
    
 
    return redirect()->route('book')->with('success', 'Buku berhasil ditambahkan!');
}
// ...
    public function create() 
{
    // Ambil semua kategori dari database
    $kategoris = kategori::all(); 
    
    // Teruskan data kategori ke view
    return view('books.create', compact('kategoris')); 
}


    // Method destroy dengan soft delete
    public function hapus(Book $book)
    {
        try {
            // Cek apakah buku ada dalam transaksi
            if ($book->transaksi && $book->transaksi->count() > 0) {
                return redirect()->route('rincians.rincian')->with('warning', 
                    'Buku tidak dapat dihapus karena terdapat ' . $book->transaksi->count() . ' transaksi terkait. Gunakan arsip untuk menonaktifkan buku.');
            }

            // Soft delete - buku tidak benar-benar dihapus dari database
            $book->delete();
 
            return redirect()->route('arsipbook')->with('success', 'Buku berhasil diarsipkan!');

        } catch (\Exception $e) {
            return redirect()->route('book')->with('error', 'Gagal mengarsipkan buku: ' . $e->getMessage());
        }
    }

    public function archive($id)
    {
        try {
            $book = Book::findOrFail($id);
            $book->delete(); // Soft delete otomatis
    
            return redirect()->route('books.archived')->with('success', 'Buku berhasil dipindahkan ke arsip.');
    
        } catch (\Exception $e) {
            return redirect()->route('book')->with('error', 'Gagal mengarsipkan buku: ' . $e->getMessage());
        }
    }
    
    public function archived()
    {
        // Ambil hanya buku yang sudah di-soft delete
        $archivedBooks = Book::onlyTrashed()
                            ->with('kategori')
                            ->orderBy('deleted_at', 'desc')
                            ->get();
        
        return view('arsipbook', compact('archivedBooks'));
    }
    
    public function restore($id)
    {
        try {
            $book = Book::withTrashed()->findOrFail($id);
            $book->restore();
    
            return redirect()->route('books.archived')
                            ->with('success', 'Buku "' . $book->judul_buku . '" berhasil dipulihkan!');
    
        } catch (\Exception $e) {
            return redirect()->route('books.archived')
                            ->with('error', 'Gagal memulihkan buku: ' . $e->getMessage());
        }
    }
    
    public function forceDelete($id)
    {
        try {
            $book = Book::withTrashed()->findOrFail($id);
            
            // Cek apakah buku memiliki transaksi terkait
            if ($book->transaksi && $book->transaksi->count() > 0) {
                return redirect()->route('books.archived')
                                ->with('warning', 
                                    'Tidak dapat menghapus permanen buku "' . $book->judul_buku . 
                                    '" karena terdapat ' . $book->transaksi->count() . ' transaksi terkait.');
            }
    
            $book->forceDelete();
    
            return redirect()->route('books.archived')
                            ->with('success', 'Buku berhasil dihapus permanen!');
    
        } catch (\Exception $e) {
            return redirect()->route('books.archived')
                            ->with('error', 'Gagal menghapus permanen: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id) // Ganti ke $id
    {
        // Cari buku berdasarkan ID
        $book = Book::findOrFail($id);
    
        // Validasi Data - HAPUS validasi kode_buku
        $request->validate([
            'judul_buku' => 'required|string|max:255',
            'penerbit' => 'required|string|max:100',
            'pengarang' => 'required|string|max:100',
            'tahun_terbit' => 'required|date',
            'kategori_id' => 'required|exists:kategori,id',
            'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);
    
        // Kelola Unggahan Cover Baru
        $path = $book->cover_buku;
        if ($request->hasFile('cover_buku')) {
            // Hapus cover lama jika ada
            if ($book->cover_buku && Storage::disk('public')->exists($book->cover_buku)) {
                Storage::disk('public')->delete($book->cover_buku);
            }
            
            // Simpan cover baru
            $path = $request->file('cover_buku')->store('covers', 'public');
        }
    
        // Perbarui Data Buku - HAPUS kode_buku dari update
        $book->update([
            'judul_buku' => $request->judul_buku,
            'penerbit' => $request->penerbit,
            'pengarang' => $request->pengarang,
            'tahun_terbit' => $request->tahun_terbit,
            'kategori_id' => $request->kategori_id,
            'cover_buku' => $path,
        ]);
    
        return redirect()->route('book')->with('success', 'Detail buku berhasil diperbarui!');
    }


}
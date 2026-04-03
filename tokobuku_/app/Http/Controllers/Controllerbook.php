<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class ControllerBook extends Controller
{
    public function showBook() 
    {
        $book = Book::all();
        return view('admin', compact('book'));
    }

    public function show($id) 
    {
        $book = Book::findorFail($id);
        return view('rincian', compact('book'));
    }

    public function create()
{
    // $categories = Kategori::all();
    // return view('books.create', compact('categories'));
    
    return view('create');
}

    public function detail()
{  
    return view('detail');
}

    public function store(Request $request)
{
    // Validasi data
    $validatedData = $request->validate([
        'kode_buku' => 'required|string|max:255|unique:book,kode_buku',
        'judul_buku' => 'required|string|max:255',
        'penerbit' => 'required|string|max:255',
        'pengarang' => 'required|string|max:255',
        'tahun_terbit' => 'required|date',
        'kategori_id' => 'required|exists:kategori,id',
        'cover_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
    ]);

            
            $book = new Book;
            $book->kode_buku = $validatedData['kode_buku'];
            $book->judul_buku = $validatedData['judul_buku'];
            $book->penerbit = $validatedData['penerbit'];
            $book->pengarang = $validatedData['pengarang'];
            $book->tahun_terbit = $validatedData['tahun_terbit'];
            $book->kategori_id = $validatedData['kategori_id'];
            
            if ($request->hasFile('cover_buku')) {
                $path = $request->file('cover_buku')->store('public/covers');
                $book->cover_buku = basename($path);
            }
    
            $book->save(); 
    
            return redirect()->route('admin')->with('success', 'Buku berhasil ditambahkan!');

}
}
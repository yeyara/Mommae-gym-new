<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title> Rincian Buku</title>
</head>
<body>
    @extends('layouts')

    @section('title', 'daftar buku')

            @section('content')
            <div class="container">
              
                <div class="detail-card">
                    <div class="detail-card-body">
                        <p><strong>Kode Buku:</strong> {{ $book->kode_buku }}</p>
                        <p><strong>Judul Buku:</strong> {{ $book->judul_buku }}</p>
                        <p><strong>Penerbit:</strong> {{ $book->penerbit }}</p>
                        <p><strong>Pengarang:</strong> {{ $book->pengarang }}</p>
                        <p><strong>Tahun Terbit:</strong> {{ $book->tahun_terbit }}</p>
                        <p><strong>Kategori:</strong> {{ $book->kategori->nama_kategori }}</p>
                        <p><strong>Jenis:</strong> {{ $book->kategori->jenis }}</p>
                        @if ($book->detail)
                        <p><strong>Harga:</strong> {{ $book->detail->harga}}</p>
                        <p><strong>Stok:</strong> {{ $book->detail->stok }}</p>
                    @else
                        <p><strong>Harga:</strong> Data detail harga belum tersedia.</p>
                        <p><strong>Stok:</strong> Data detail stok belum tersedia.</p>
                    @endif
                         <div style="margin-top: 20px; margin-bottom: 20px;">
                            <strong>Cover Buku:</strong>
                              @if($book->cover_buku)
                               <img src="{{ asset('storage/covers/' . $book->cover_buku) }}" alt="Cover {{ $book->judul_buku }}" style="max-width: 200px; height: auto; display: block; margin-top: 10px;">
                               @else
                              <p>Tidak ada cover buku tersedia.</p>
                              @endif
                             </div>
                             <a href="{{ route('rincians.edit', $book->id) }}" class="btn btn-warning">
                                Edit
                            </a>
        
                            <form action="{{ route('rincians.hapus', $book->id) }}" method="POST" style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus buku ini?')">
                                    Hapus
                                </button>
                            </form>
                    </div>
                    @endsection
                </div>
            </div>
</body>
</html>
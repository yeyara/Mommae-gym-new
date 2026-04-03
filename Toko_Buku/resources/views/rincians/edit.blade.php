@extends('layouts')

@section('title', 'Edit Rincian Buku')

@section('content')

<div class="container mt-4">
<h2>Edit Detail Buku: {{ $book->judul_buku }}</h2>

<form action="{{ route('rincians.update', $book->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT') 

    <h4 class="mt-4 mb-3 text-primary">Data Utama Buku</h4>

    <div class="mb-3">
        <label for="kode_buku" class="form-label">Kode Buku</label>
        <!-- Kode Buku di-disable tapi nilainya dikirim via hidden field -->
        <input type="text" class="form-control" value="{{ $book->kode_buku }}" disabled>
        <input type="hidden" name="kode_buku" value="{{ $book->kode_buku }}">
    </div>

    <div class="mb-3">
        <label for="judul_buku" class="form-label">Judul Buku</label>
        <input type="text" name="judul_buku" class="form-control" value="{{ old('judul_buku', $book->judul_buku) }}" required>
        @error('judul_buku') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    
    <div class="mb-3">
        <label for="penerbit" class="form-label">Penerbit</label>
        <input type="text" name="penerbit" class="form-control" value="{{ old('penerbit', $book->penerbit) }}" required>
        @error('penerbit') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    
    <div class="mb-3">
        <label for="pengarang" class="form-label">Pengarang</label>
        <input type="text" name="pengarang" class="form-control" value="{{ old('pengarang', $book->pengarang) }}" required>
        @error('pengarang') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="tahun_terbit" class="form-label">Tahun Terbit</label>
        <input type="date" name="tahun_terbit" class="form-control" value="{{ old('tahun_terbit', $book->tahun_terbit) }}" required>
        @error('tahun_terbit') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    
    <div class="mb-3">
        <label for="kategori_id" class="form-label">Kategori</label>
        <!-- Pastikan variabel yang dikirim dari controller adalah $kategori (singular) -->
        <select name="kategori_id" class="form-select" required>
            @foreach($kategori as $kat) 
                <option value="{{ $kat->id }}" {{ old('kategori_id', $book->kategori_id) == $kat->id ? 'selected' : '' }}>
                    {{ $kat->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_id') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    {{-- Input Cover Buku --}}
    <div class="mb-3">
        <label for="cover_buku" class="form-label">Ganti Cover Buku</label>
        @if($book->cover_buku)
            <p><img src="{{ asset('storage/covers/' . $book->cover_buku) }}" style="max-width: 100px; border-radius: 5px;"></p>
        @endif
        <input type="file" name="cover_buku" class="form-control">
        @error('cover_buku') <div class="text-danger">{{ $message }}</div> @enderror
    </div>

    <div class="mb-3">
        <label for="harga" class="form-label">Harga (Rp)</label>
        <input type="number" name="harga" class="form-control" 
               value="{{ old('harga', $book->detail?->harga ?? 0) }}" required>
        @error('harga') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    
    <div class="mb-3">
        <label for="stok" class="form-label">Stok</label>
        <input type="number" name="stok" class="form-control" 
               value="{{ old('stok', $book->detail?->stok ?? 0) }}" required>
        @error('stok') <div class="text-danger">{{ $message }}</div> @enderror
    </div>
    
    <input type="hidden" name="detail_id" value="{{ $book->detail?->id }}">


    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-end mt-4">
        <a href="{{ route('book', $book->id) }}" class="btn btn-secondary me-2">Batal</a>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>

</div>
@endsection
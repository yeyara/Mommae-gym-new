@extends('layouts')

@section('title', 'Edit Detail Buku')

@section('content')
    <div class="container mt-5">
        <h2>Edit Detail: {{ $detail->book->judul_buku }} ({{ $detail->book->kode_buku }})</h2>
        
        {{-- Menggunakan method PUT untuk update --}}
        <form action="{{ route('details.update', $detail->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            {{-- Field Stok --}}
            <div class="form-group mb-3">
                <label for="stok">Stok:</label>
                <input type="number" 
                       class="form-control @error('stok') is-invalid @enderror" 
                       id="stok" 
                       name="stok" 
                       value="{{ old('stok', $detail->stok) }}"
                       required min="0">
                @error('stok')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Field Harga --}}
            <div class="form-group mb-3">
                <label for="harga">Harga (Rp):</label>
                <input type="number" 
                       class="form-control @error('harga') is-invalid @enderror" 
                       id="harga" 
                       name="harga" 
                       value="{{ old('harga', $detail->harga) }}"
                       required min="0">
                @error('harga')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-warning mt-3">Perbarui Detail</button>
            <a href="{{ route('buku.show', $detail->book_id) }}" class="btn btn-secondary mt-3">Batal</a>
        </form>

        <hr class="my-4">

        {{-- Form Hapus Detail --}}
        <h3>Hapus Detail</h3>
        <p>Gunakan tombol ini untuk menghapus Stok dan Harga buku ini. Anda tidak akan dapat melihat detailnya lagi di halaman rincian.</p>
        <form action="{{ route('details.destroy', $detail->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus detail (stok dan harga) buku ini?');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Hapus Detail</button>
        </form>
    </div>
@endsection
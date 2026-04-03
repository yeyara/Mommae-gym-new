@extends('layouts')

@section('title', 'Tambah Detail Buku')

@section('content')
<div class="container">
    <h2>Tambah Detail Buku Baru</h2>

    {{-- Form untuk menyimpan data detail baru --}}
    {{-- Arahkan ke route 'details.store' yang akan menangani proses penyimpanan --}}
    <form action="{{ route('details.store') }}" method="POST">
        @csrf {{-- Token keamanan wajib di Laravel --}}

        {{-- Field untuk memilih Buku (menggunakan ID Buku sebagai Foreign Key) --}}
        <div class="mb-3">
            <label for="book_id" class="form-label">Pilih Buku</label>
            {{-- Anda perlu menyediakan variabel $books yang berisi daftar buku dari Controller --}}
            <select class="form-control @error('book_id') is-invalid @enderror" id="book_id" name="book_id" required>
                <option value="">-- Pilih Buku --</option>
                {{-- Loop ini berasumsi Controller Anda mengirimkan variabel $books --}}
                {{-- $books adalah koleksi dari semua data buku yang tersedia --}}
                @foreach($books as $book)
                    <option value="{{ $book->id }}" {{ old('book_id') == $book->id ? 'selected' : '' }}>
                        {{ $book->judul_buku }}
                    </option>
                @endforeach
            </select>
            @error('book_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Field untuk Stok --}}
        <div class="mb-3">
            <label for="stok" class="form-label">Stok</label>
            <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok" value="{{ old('stok') }}" required min="0">
            @error('stok')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- Field untuk Harga --}}
        <div class="mb-3">
            <label for="harga" class="form-label">Harga (Rp)</label>
            <input type="number" class="form-control @error('harga') is-invalid @enderror" id="harga" name="harga" value="{{ old('harga') }}" required min="0">
            @error('harga')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Simpan Detail</button>
        <a href="{{ route('details.tambah') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
@extends('layouts')

@section('title', 'Tambah Kategori')

@section('content')
    <div class="container mt-5">
        <h2>Tambah Kategori dan Jenis Baru</h2>
        
        {{-- Menampilkan pesan feedback setelah proses store --}}
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Form ini hanya untuk data baru, tidak menampilkan data lama --}}
        <form action="{{ route('kategori.store') }}" method="POST">
            @csrf
            
            {{-- 1. Field Nama Kategori BARU (Input Text) --}}
            <div class="form-group mb-3">
                <label for="nama_kategori">Nama Kategori Baru:</label>
                <input type="text" 
                       class="form-control @error('nama_kategori') is-invalid @enderror" 
                       id="nama_kategori" 
                       name="nama_kategori" 
                       value="{{ old('nama_kategori') }}"
                       required>
                {{-- Menampilkan error validasi --}}
                @error('nama_kategori')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- 2. Field Jenis (Input Teks, BUKAN Dropdown) --}}
            <div class="form-group mb-3">
                <label for="jenis">Jenis:</label>
                <input type="text" 
                       class="form-control @error('jenis') is-invalid @enderror" 
                       id="jenis" 
                       name="jenis" 
                       value="{{ old('jenis') }}"
                       required>
                {{-- Menampilkan error validasi --}}
                @error('jenis')
                    <div class="invalid-feedback">
                        {{ $message }}
                    </div>
                @enderror
            </div>
            
            <button type="submit" class="btn btn-primary mt-3">Simpan Kategori Baru</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-3">Batal</a>
        </form>
    </div>
@endsection

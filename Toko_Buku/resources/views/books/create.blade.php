<!DOCTYPE html>
<html>
<head>
    <title>Input Buku Baru</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @extends('layouts')

    @section('title', 'daftar buku')

    @section('content')
    <div class="main-container">

        <div class="form-container">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="kode_buku">Kode Buku:</label>
                    <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku') }}" required>
                    @error('kode_buku') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="judul_buku">Judul Buku:</label>
                    <input type="text" id="judul_buku" name="judul_buku" value="{{ old('judul_buku') }}" required>
                    @error('judul_buku') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="penerbit">Penerbit:</label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" required>
                    @error('penerbit') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="pengarang">Pengarang:</label>
                    <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang') }}" required>
                    @error('pengarang') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit:</label>
                    <input type="date" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required>
                    @error('tahun_terbit') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="kategori_id">Kategori:</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        {{-- Loop melalui data $kategoris yang dikirim dari controller --}}
                        @foreach($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    @error('kategori_id') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="jenis">Jenis:</label>
                    {{-- Kita akan menggunakan nama 'jenis' karena valuenya adalah string Fiksi/Non-Fiksi --}}
                    <select id="jenis" name="jenis" required>
                        <option value="">Pilih Jenis</option>
                        {{-- Loop untuk Jenis --}}
                        @foreach($kategoris->unique('jenis') as $kategori)
                            <option value="{{ $kategori->jenis }}" {{ old('jenis') == $kategori->jenis ? 'selected' : '' }}>
                                {{ $kategori->jenis }}
                            </option>
                        @endforeach
                    </select>
                    {{-- Catatan: Jika Jenis adalah ID di database, Anda harus mengarahkannya ke kolom ID yang benar --}}
                    @error('jenis') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="stok">Stok:</label>
                    <input type="number" id="stok" name="stok" value="{{ old('stok') }}" required min="0">
                    @error('stok') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label for="harga">Harga:</label>
                    <input type="number" id="harga" name="harga" value="{{ old('harga') }}" required min="0">
                    @error('harga') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>

                <div class="form-group">
                    <label for="cover_buku">Cover Buku:</label>
                    <input type="file" id="cover_buku" name="cover_buku">
                    @error('cover_buku') <div class="alert alert-danger">{{ $message }}</div> @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
            </form>
        </div>
    </div>
    @endsection
</body>
</html>
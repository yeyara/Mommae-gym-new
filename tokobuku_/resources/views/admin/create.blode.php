<!DOCTYPE html>
<html>
<head>
    <title>Input Buku Baru</title>
    @vite('resources/css/from.css')
    <style>
        .alert-danger {
            color: #721c24;
            background-color: #f8d7da;
            border-color: #f5c6cb;
            padding: .75rem 1.25rem;
            margin-top: .25rem;
            border: 1px solid transparent;
            border-radius: .25rem;
        }
    </style>
</head>
<body>
    <div class="main-container">

        <h1 class="section-title">Input Data Buku Baru</h1>
        <div class="form-container">
            <form action="{{ route('books.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label for="kode_buku">Kode Buku:</label>
                    <input type="text" id="kode_buku" name="kode_buku" value="{{ old('kode_buku') }}" required>
                    @error('kode_buku')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="judul_buku">Judul Buku:</label>
                    <input type="text" id="judul_buku" name="judul_buku" value="{{ old('judul_buku') }}" required>
                    @error('judul_buku')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="penerbit">Penerbit:</label>
                    <input type="text" id="penerbit" name="penerbit" value="{{ old('penerbit') }}" required>
                    @error('penerbit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="pengarang">Pengarang:</label>
                    <input type="text" id="pengarang" name="pengarang" value="{{ old('pengarang') }}" required>
                    @error('pengarang')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="tahun_terbit">Tahun Terbit:</label>
                    <input type="date" id="tahun_terbit" name="tahun_terbit" value="{{ old('tahun_terbit') }}" required>
                    @error('tahun_terbit')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kategori_id">Kategori:</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">Pilih Kategori</option>
                        <option value="1" {{ old('kategori_id') == 1 ? 'selected' : '' }}>Fiksi</option>
                        <option value="2" {{ old('kategori_id') == 2 ? 'selected' : '' }}>Non Fiksi</option>
                    </select>
                    @error('kategori_id')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="cover_buku">Cover Buku:</label>
                    <input type="file" id="cover_buku" name="cover_buku">
                    @error('cover_buku')
                        <div class="alert alert-danger">{{ $message }}</div>
                    @enderror
                </div>
                
                <button type="submit" class="btn btn-primary">Simpan Buku</button>
            </form>
        </div>

        <div class="button-container">
            <a href="{{ route('admin') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</body>
</html>
@extends('layouts')

@section('title', 'Edit Kategori')

@section('content')
    <div class="container mt-5">
        <h2>Edit Kategori: {{ $kategori->nama_kategori }}</h2>
        
        {{-- Form ini harus mengarah ke method 'update' di Controller Anda --}}
        <form action="{{ route('kategori.update', $kategori->id) }}" method="POST">
            @csrf
            {{-- Gunakan method PUT/PATCH untuk update data --}}
            @method('PUT') 
            
            {{-- Field Nama Kategori --}}
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori:</label>
                <input type="text" 
                       class="form-control" 
                       id="nama_kategori" 
                       name="nama_kategori" 
                       value="{{ old('nama_kategori', $kategori->nama_kategori) }}" 
                       required>
            </div>
            
            {{-- Field Jenis Kategori (Contoh: Fiksi/Non-Fiksi) --}}
            <div class="form-group">
                <label for="jenis">Jenis Kategori:</label>
                <select class="form-control" id="jenis" name="jenis" required>
                    <option value="Fiksi" {{ old('jenis', $kategori->jenis) == 'Fiksi' ? 'selected' : '' }}>Fiksi</option>
                    <option value="Non-Fiksi" {{ old('jenis', $kategori->jenis) == 'Non-Fiksi' ? 'selected' : '' }}>Non-Fiksi</option>
                </select>
            </div>
            
            <button type="submit" class="btn btn-primary mt-3">Simpan Perubahan</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary mt-3">Batal</a>
        </form>
    </div>
@endsection
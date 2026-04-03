@extends('layouts')

@section('title', 'Konfirmasi Hapus Kategori')

@section('content')
    <div class="container mt-5">
        <h2>Konfirmasi Hapus</h2>
        
        <div class="alert alert-danger" role="alert">
            <strong>Peringatan!</strong> Anda akan menghapus kategori <strong>"{{ $kategori->nama_kategori }}"</strong>.
            Tindakan ini tidak dapat dibatalkan.
        </div>
        
        {{-- Tampilkan detail buku terkait untuk konfirmasi --}}
        @if($kategori->books->count() > 0)
            <div class="alert alert-warning">
                Kategori ini memiliki {{ $kategori->books->count() }} buku terkait. Pastikan menghapus atau memindahkan buku-buku tersebut terlebih dahulu, atau atur relasi di database agar buku otomatis terhapus (*cascade*).
                <br>Buku terkait:
                <ul>
                    @foreach($kategori->books as $buku)
                        <li>{{ $buku->judul_buku }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Form ini harus mengarah ke method 'destroy' di Controller Anda --}}
        <form action="{{ route('kategori.destroy', $kategori->id) }}" method="POST">
            @csrf
            {{-- Gunakan method DELETE untuk penghapusan --}}
            @method('DELETE') 
            
            <p>Apakah Anda yakin ingin menghapus kategori ini?</p>
            
            <button type="submit" class="btn btn-danger">Ya, Hapus Sekarang</button>
            <a href="{{ route('kategori.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
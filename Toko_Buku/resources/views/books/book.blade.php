
    @extends('layouts')

    @section('title', 'daftar buku')

            @section('content')
             <div class="content">
                <h1 class="section-title">Data Buku</h1>
                <div class="button-actions">
                    <a href="{{ route('create') }}" class="btn btn-success">Tambah Buku</a>
                    <a href="{{ route('kategori') }}" class="btn btn-success">Lihat Kategori</a>
                </div>

                <div class="book-card-container">
                    @foreach($book as $b)
                        <div class="book-card">
                            <div class="book-cover">
                                <img src="{{ asset('storage/covers/' . $b->cover_buku) }}" alt="Cover Buku">
                            </div>
                            <div class="book-details">
                                <p class="book-code"><strong>Kode Buku:</strong> {{ $b->kode_buku }}</p>
                                <h3 class="book-title">{{ $b->judul_buku }}</h3>
                                <p class="book-year"><strong>Tahun Terbit:</strong> {{ $b->tahun_terbit }}</p>
                            </div>
                            <a href="{{ route('book.show', $b->id) }}" class="btn btn-info">Rincian</a>
                        </div>
                    @endforeach
                </div>
                <div class="book-card-container">
    @foreach($book as $b)
        <div class="book-card">
            <div class="book-cover">
                <img src="{{ asset('storage/covers/' . $b->cover_buku) }}" alt="Cover Buku">
            </div>
            <div class="book-details">
                <p class="book-code"><strong>Kode Buku:</strong> {{ $b->kode_buku }}</p>
                <h3 class="book-title">{{ $b->judul_buku }}</h3>
                <p class="book-year"><strong>Tahun Terbit:</strong> {{ $b->tahun_terbit }}</p>
            </div>
            <a href="{{ route('book.show', $b->id) }}" class="btn btn-info">Rincian</a>
        </div>
    @endforeach
</div>
@endsection

@extends('layout2')

@section('title', 'Daftar Buku')

@section('content')
<div class="container mt-4">
    
    <div id="status-message" class="alert mt-3" style="display:none;"></div>
    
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
                {{-- Asumsi Anda memiliki harga di model buku Anda --}}
                {{-- <p class="book-price"><strong>Harga:</strong> Rp {{ number_format($b->harga ?? 0, 0, ',', '.') }}</p> --}}
            </div>
            
            <div class="book-actions">
                <a href="{{ route('detailbuku', $b->id) }}" class="btn btn-info btn-sm">Rincian</a>
                
                {{-- TOMBOL BARU: Tambah ke Keranjang --}}
                <button 
                    class="btn btn-success btn-sm btn-tambah-keranjang" 
                    data-book-id="{{ $b->id }}"
                    data-book-title="{{ $b->judul_buku }}"
                    type="button">
                    <i class="fa fa-cart-plus me-1"></i> Keranjang
                </button>
            </div>
        </div>
        @endforeach
    </div>
    
</div>

{{-- Tambahkan script yang diperlukan --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    // Pastikan token CSRF tersedia
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    /**
     * Menampilkan pesan status di atas keranjang/katalog.
     * @param {string} message 
     * @param {string} type 
     */
    function showStatus(message, type = 'info') {
        const msgDiv = $('#status-message');
        msgDiv.text(message);
        msgDiv.removeClass().addClass(`alert alert-${type} mt-3`).show();
        setTimeout(() => msgDiv.fadeOut(500), 3000);
    }
    
    // Fungsi untuk menangani penambahan buku ke keranjang
    $('.btn-tambah-keranjang').on('click', function() {
        const button = $(this);
        const bukuId = button.data('book-id');
        const bukuTitle = button.data('book-title');
        
        button.prop('disabled', true).html('<i class="fa fa-spinner fa-spin"></i> Memproses...');
        
        // Panggil endpoint API untuk menambah ke keranjang
        $.ajax({
            url: "{{ route('keranjang.tambah') }}",
            method: 'POST',
            data: { 
                book_id: bukuId, 
                qty: 1 // Default 1 item
            },
            success: function(response) {
                showStatus(`"${bukuTitle}" berhasil ditambahkan ke keranjang!`, 'success');
            },
            error: function(xhr) {
                let errorMessage = 'Gagal menambahkan buku. Coba lagi.';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMessage = xhr.responseJSON.message;
                }
                showStatus(`Error: ${errorMessage}`, 'danger');
            },
            complete: function() {
                button.prop('disabled', false).html('<i class="fa fa-cart-plus me-1"></i> Keranjang');
            }
        });
    });
</script>
@endsection
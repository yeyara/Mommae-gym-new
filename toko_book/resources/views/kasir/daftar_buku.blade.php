@extends('layout2.app') 

@section('content')
<div class="container mt-4">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h1>Pilih Buku</h1>

    <div class="input-group mb-4">
        <input type="text" class="form-control form-control-lg" id="search_keyword" placeholder="Masukkan Judul atau Kode Buku" autofocus>
        <button class="btn btn-primary" type="button" id="search_button">Cari</button>
        <a href="{{ route('kasir.keranjang.tampil') }}" class="btn btn-warning ms-2">Lanjut ke Keranjang &rarr;</a>
    </div>

    <div id="book_list_container">
        {{-- Daftar buku hasil pencarian atau daftar awal akan dimuat di sini --}}
        <p class="text-center text-muted">Silakan cari buku menggunakan kolom di atas.</p>
    </div>

    <div id="status_message" class="fixed-bottom p-3"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Konfigurasi Axios dan DOM
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    const keywordInput = document.getElementById('search_keyword');
    const bookListContainer = document.getElementById('book_list_container');
    const statusMessageDiv = document.getElementById('status_message');

    function showStatus(message, type = 'info') {
        statusMessageDiv.innerHTML = `<div class="alert alert-${type} p-2">${message}</div>`;
        setTimeout(() => { statusMessageDiv.innerHTML = ''; }, 3000);
    }
    
    // --- Logika Pencarian ---
    document.getElementById('search_button').addEventListener('click', doSearch);
    keywordInput.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') doSearch();
    });

    async function doSearch() {
        const keyword = keywordInput.value.trim();
        if (keyword.length < 3) {
            return showStatus('Masukkan minimal 3 karakter untuk mencari.', 'warning');
        } 
        bookListContainer.innerHTML = '<p class="text-center">Mencari...</p>';

        try {
            const response = await axios.get('/kasir/cari-buku', { params: { keyword: keyword } });
            renderBookList(response.data);
        } catch (error) {
            showStatus('Gagal mencari buku.', 'danger');
            bookListContainer.innerHTML = '<p class="text-center text-danger">Terjadi kesalahan saat mencari data.</p>';
        }
    }
    
    function renderBookList(books) {
        let html = '<div class="row row-cols-1 row-cols-md-3 g-4">';
        if (books.length === 0) {
            html = '<p class="text-center text-muted">Buku tidak ditemukan.</p>';
        } else {
            books.forEach(book => {
                const disabled = book.stok === 0 ? 'disabled' : '';
                const stockStatus = book.stok === 0 ? 'Stok Habis' : `Stok: ${book.stok}`;
                
                html += `
                    <div class="col">
                        <div class="card h-100">
                            <div class="card-body">
                                <h5 class="card-title">${book.judul_buku}</h5>
                                <p class="card-text">
                                    <small class="text-muted">Oleh: ${book.pengarang}</small><br>
                                    <strong>Harga: Rp ${book.harga.toLocaleString('id-ID')}</strong>
                                </p>
                            </div>
                            <div class="card-footer d-flex justify-content-between">
                                <span class="text-${book.stok === 0 ? 'danger' : 'success'}">${stockStatus}</span>
                                <button class="btn btn-sm btn-success add-to-cart-btn" data-id="${book.id}" ${disabled}>
                                    Tambah ke Keranjang
                                </button>
                            </div>
                        </div>
                    </div>
                `;
            });
            html += '</div>';
        }
        bookListContainer.innerHTML = html;
        
        // Attach listener ke tombol Tambah
        document.querySelectorAll('.add-to-cart-btn').forEach(button => {
            button.addEventListener('click', function() {
                addToCart(this.dataset.id);
            });
        });
    }

    // --- Logika Tambah ke Keranjang ---
    async function addToCart(bukuId) {
        try {
            const response = await axios.post('/kasir/keranjang/tambah', { buku_id: bukuId, qty: 1 });
            // Response dari tambahKeKeranjang seharusnya mengembalikan data keranjang terbaru
            
            showStatus(`Buku berhasil ditambahkan. Total item di keranjang: ${response.data.items.length}`, 'success');
        } catch (error) {
            const msg = error.response.data.message || 'Gagal menambahkan buku ke keranjang.';
            showStatus(msg, 'danger');
        }
    }
</script>
@endsection
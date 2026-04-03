@extends('layout2')

@section('content')
<div class="container mt-4">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h1>Keranjang Belanja</h1>

    <div class="d-flex justify-content-between mb-3">
        <a href="{{ route('kasir.katalog') }}" class="btn btn-secondary">&larr; Tambah Buku Lain</a>
        <a href="{{ route('kasir.bayar') }}" id="lanjut_bayar_btn" class="btn btn-success btn-lg" disabled>
            Lanjut Pembayaran (Rp 0) &rarr;
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped" id="cart_table">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th style="width: 120px;">Qty</th>
                    <th>Harga Jual</th>
                    <th>Subtotal</th>
                    <th style="width: 50px;">Hapus</th>
                </tr>
            </thead>
            <tbody id="cart_items_container">
                <tr><td colspan="5" class="text-center text-muted">Memuat keranjang...</td></tr>
            </tbody>
        </table>
    </div>
    
    <div id="status_message" class="fixed-bottom p-3"></div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Konfigurasi Axios dan DOM
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    const cartContainer = document.getElementById('cart_items_container');
    const lanjutBayarBtn = document.getElementById('lanjut_bayar_btn');
    const statusMessageDiv = document.getElementById('status_message');
    
    let currentCartData = { items: [], grand_total: 0 };

    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
    }
    
    function showStatus(message, type = 'info') {
        statusMessageDiv.innerHTML = `<div class="alert alert-${type} p-2">${message}</div>`;
        setTimeout(() => { statusMessageDiv.innerHTML = ''; }, 3000);
    }

    // --- Logika API Call ---
    async function fetchCartData() {
        try {
            const response = await axios.get('/kasir/keranjang/data');
            currentCartData = response.data;
            renderCart();
        } catch (error) {
            showStatus('Gagal memuat data keranjang.', 'danger');
            console.error(error);
        }
    }
    
    async function updateQty(bukuId, newQty) {
        try {
            const response = await axios.post('/kasir/keranjang/tambah', { buku_id: bukuId, qty: newQty });
            currentCartData = response.data;
            renderCart();
            showStatus('Kuantitas berhasil diupdate.', 'success');
        } catch (error) {
            const msg = error.response.data.message || 'Gagal mengupdate kuantitas.';
            showStatus(msg, 'danger');
            fetchCartData(); // Muat ulang data untuk mengembalikan nilai sebelumnya
        }
    }

    async function deleteCartItem(itemId) {
        if (!confirm('Yakin ingin menghapus item ini?')) return;
        try {
            const response = await axios.delete(`/kasir/keranjang/${itemId}`);
            currentCartData = response.data;
            renderCart();
            showStatus('Item berhasil dihapus.', 'success');
        } catch (error) {
            showStatus('Gagal menghapus item.', 'danger');
        }
    }
    
    // --- Render dan Listener ---
    function renderCart() {
        let html = '';
        if (currentCartData.items.length === 0) {
            html = `<tr><td colspan="5" class="text-center text-muted">Keranjang masih kosong.</td></tr>`;
            lanjutBayarBtn.disabled = true;
            lanjutBayarBtn.textContent = 'Lanjut Pembayaran (Rp 0)';
        } else {
            currentCartData.items.forEach(item => {
                html += `
                    <tr>
                        <td>${item.judul_buku} <span class="badge bg-secondary">${item.kode_buku}</span></td>
                        <td>
                            <input type="number" value="${item.qty}" min="1" max="${item.stok_saat_ini}" 
                                   data-buku-id="${item.buku_id}" data-keranjang-id="${item.keranjang_id}" 
                                   data-current-qty="${item.qty}"
                                   class="form-control form-control-sm cart-qty-input">
                        </td>
                        <td>${formatRupiah(item.harga)}</td>
                        <td><strong>${formatRupiah(item.subtotal)}</strong></td>
                        <td><button class="btn btn-danger btn-sm remove-item" data-id="${item.keranjang_id}">Hapus</button></td>
                    </tr>
                `;
            });
            
            // Baris Total
            html += `
                <tr class="table-primary">
                    <td colspan="3" class="text-end fw-bold">TOTAL BAYAR</td>
                    <td><strong>${formatRupiah(currentCartData.grand_total)}</strong></td>
                    <td></td>
                </tr>
            `;
            
            lanjutBayarBtn.disabled = false;
            lanjutBayarBtn.textContent = `Lanjut Pembayaran (${formatRupiah(currentCartData.grand_total)}) \u2192`;
        }
        cartContainer.innerHTML = html;
        attachCartListeners();
    }
    
    function attachCartListeners() {
        document.querySelectorAll('.remove-item').forEach(button => {
            button.addEventListener('click', function() {
                deleteCartItem(this.dataset.id);
            });
        });
        
        document.querySelectorAll('.cart-qty-input').forEach(input => {
            input.addEventListener('change', function() {
                const newQty = parseInt(this.value);
                const bukuId = this.dataset.bukuId;
                
                // Gunakan fungsi updateQty dengan QTY BARU
                updateQty(bukuId, newQty);
            });
        });
    }

    // Load data saat halaman dimuat
    fetchCartData();
</script>
@endsection
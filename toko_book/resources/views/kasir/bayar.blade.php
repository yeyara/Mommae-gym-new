
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <title> Rincian Buku</title>
</head>
<body>
@extends('layout2')

@section('content')
<div class="container mt-4">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <h1>Pembayaran Transaksi</h1>
    
    {{-- <a href="{{ route('keranjang') }}" class="btn btn-secondary mb-4">&larr; Kembali ke Keranjang</a> --}}

    <div class="row">
        <div class="col-md-6">
            <div class="card p-3">
                <h4 class="card-title">Ringkasan Pesanan</h4>
                <div id="summary_items_container">
                    <p class="text-muted">Memuat item...</p>
                </div>
                <hr>
                <p class="fs-4 fw-bold">TOTAL : <span class="float-end" id="final_grand_total">Rp 0</span></p>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card p-4 bg-light">
                <h4 class="card-title">Form Pembayaran</h4>
                <div class="mb-3">
                    <label for="payment_method" class="form-label">Metode Pembayaran</label>
                    <select id="payment_method" class="form-select form-select-lg">
                        <option value="Tunai">Tunai</option>
                        <option value="Transfer">Transfer Bank</option>
                        <option value="QRIS">QRIS</option>
                    </select>
                </div>
                
                <div class="mb-3">
                    <label for="cash_paid_input" class="form-label">Uang Dibayarkan (Tunai)</label>
                    <input type="number" class="form-control form-control-lg" id="cash_paid_input" placeholder="0" min="0">
                </div>
                
                <p class="fs-3">Kembalian: <span class="float-end fw-bold text-success" id="final_change_display">Rp 0</span></p>
                
                <button class="btn btn-success btn-lg mt-3" id="checkout_button" disabled>Selesaikan Transaksi</button>
                <div id="status_message" class="mt-3 text-center"></div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
<script>
    // Konfigurasi Axios dan DOM
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    axios.defaults.headers.common['X-CSRF-TOKEN'] = csrfToken;
    const summaryContainer = document.getElementById('summary_items_container');
    const finalTotalDisplay = document.getElementById('final_grand_total');
    const cashPaidInput = document.getElementById('cash_paid_input');
    const changeDisplay = document.getElementById('final_change_display');
    const checkoutButton = document.getElementById('checkout_button');
    const paymentMethodSelect = document.getElementById('payment_method');
    const statusMessageDiv = document.getElementById('status_message');
    
    let finalCartData = { items: [], grand_total: 0 };
    
    function formatRupiah(number) {
        return new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR' }).format(number);
    }
    
    function showStatus(message, type = 'info') {
        statusMessageDiv.innerHTML = `<div class="alert alert-${type} p-2">${message}</div>`;
        setTimeout(() => { statusMessageDiv.innerHTML = ''; }, 5000);
    }

    // --- Logika Load & Render ---
    async function loadSummary() {
        try {
            const response = await axios.get('/kasir/keranjang/data');
            finalCartData = response.data;
            
            if (finalCartData.items.length === 0) {
                alert("Keranjang kosong. Anda akan di arahkan kembali.");
                window.location.href = '{{ route('keranjang') }}';
                return;
            }
            renderSummary();
            renderChange();

        } catch (error) {
            showStatus('Gagal memuat ringkasan. Coba lagi.', 'danger');
            console.error(error);
        }
    }
    
    function renderSummary() {
        let html = '<ul class="list-group list-group-flush">';
        finalCartData.items.forEach(item => {
            html += `
                <li class="list-group-item d-flex justify-content-between">
                    <span>${item.judul_buku} (${item.qty}x)</span>
                    <span>${formatRupiah(item.subtotal)}</span>
                </li>
            `;
        });
        html += '</ul>';
        summaryContainer.innerHTML = html;
        finalTotalDisplay.textContent = formatRupiah(finalCartData.grand_total);
    }
    
    function renderChange() {
        const total = finalCartData.grand_total;
        let paid = parseFloat(cashPaidInput.value) || 0;
        const method = paymentMethodSelect.value;
        
        if (method !== 'Tunai') {
            paid = total; // Anggap non-tunai lunas
            cashPaidInput.value = total;
            cashPaidInput.disabled = true;
        } else {
            cashPaidInput.disabled = false;
        }

        const change = paid - total;
        
        changeDisplay.textContent = formatRupiah(change);
        
        // Aktifkan tombol Checkout
        checkoutButton.disabled = total === 0 || change < 0; 
    }
    
    // --- Logika Checkout ---
    checkoutButton.addEventListener('click', async () => {
        if (checkoutButton.disabled) return;
        
        const totalBayar = finalCartData.grand_total;
        const uangDibayar = parseFloat(cashPaidInput.value);
        const metodePembayaran = paymentMethodSelect.value;
        
        try {
            checkoutButton.disabled = true;
            showStatus('Memproses transaksi...', 'info');

            const response = await axios.post('/kasir/checkout', {
                total_bayar: totalBayar,
                uang_dibayar: uangDibayar,
                metode_pembayaran: metodePembayaran,
            });
            
            // Transaksi Selesai: Arahkan ke Struk
            alert('Transaksi Berhasil! Mencetak struk...');
            window.location.href = `/kasir/struk/${response.data.transaksi_id}`; 

        } catch (error) {
            checkoutButton.disabled = false;
            let msg = 'Transaksi gagal. Cek stok atau validasi pembayaran.';
            if (error.response && error.response.data && error.response.data.message) {
                msg = error.response.data.message;
            }
            showStatus(msg, 'danger');
        }
    });

    // Event Listeners
    cashPaidInput.addEventListener('input', renderChange);
    paymentMethodSelect.addEventListener('change', renderChange);

    // Muat data saat halaman dimuat
    loadSummary();
</script>
@endsection
</body>
</html>
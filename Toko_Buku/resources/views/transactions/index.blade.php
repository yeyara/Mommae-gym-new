
<div class="container-fluid">
    <h1 class="mb-4">Tambah Transaksi Penjualan Baru</h1>

    {{-- Notifikasi Sukses/Gagal --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- FORM INPUT TRANSAKSI BARU --}}
    <div class="card mb-5">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Input Transaksi Baru</h4>
        </div>
        <div class="card-body">
            <form action="{{ route('transactions.store') }}" method="POST">
                @csrf

                {{-- Header Form Transaksi --}}
                <div class="row mb-3">
                    <div class="col-md-4">
                        <label for="transaction_date" class="form-label">Tanggal Transaksi</label>
                        <input type="date" class="form-control" id="transaction_date" name="transaction_date" value="{{ old('transaction_date', now()->format('Y-m-d')) }}" required>
                        @error('transaction_date') <span class="text-danger">{{ $message }}</span> @enderror
                    </div>
                    <div class="col-md-4">
                        <label for="cashier_name" class="form-label">Kasir (Admin)</label>
                        {{-- Nilai ini diambil dari Auth::user()->name di Controller --}}
                        <input type="text" class="form-control" id="cashier_name" value="{{ $cashierName }}" readonly>
                        {{-- user_id diambil otomatis dari Auth::id() di Controller --}}
                    </div>
                    <div class="col-md-4">
                        <label for="transaction_code" class="form-label">Kode Transaksi (Otomatis)</label>
                        <input type="text" class="form-control" id="transaction_code" value="Otomatis Dibuat Saat Simpan" readonly>
                    </div>
                </div>

                <hr>

                {{-- Detail Item Transaksi --}}
                <h5>Detail Buku (Maks. 10 baris)</h5>
                <table class="table table-bordered" id="transaction-items-table">
                    <thead>
                        <tr>
                            <th style="width: 40%;">Buku</th>
                            <th style="width: 20%;">Harga Satuan</th>
                            <th style="width: 15%;">Jumlah</th>
                            <th style="width: 15%;">Subtotal</th>
                            <th style="width: 10%;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        {{-- Baris item transaksi akan ditambahkan di sini --}}
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan="3" class="text-end"><strong>TOTAL KESELURUHAN</strong></td>
                            <td id="grand-total-display">Rp 0.00</td>
                            <td></td>
                        </tr>
                    </tfoot>
                </table>

                <button type="button" class="btn btn-sm btn-success mb-3" id="add-item-btn">Tambah Buku</button>
                @error('items') <div class="text-danger">Minimal harus ada 1 buku yang diinput.</div> @enderror

                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-lg btn-primary">Simpan Transaksi</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-secondary">Kembali ke Riwayat</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Ambil data buku dari PHP ke JS
    const availableBooks = @json($books->keyBy('id'));
    let itemCounter = 0;

    /**
     * Menghasilkan HTML untuk dropdown buku
     */
    function generateBookSelect(counter) {
        let options = '<option value="">Pilih Buku</option>';
        for (const id in availableBooks) {
            options += `<option value="${id}">${availableBooks[id].title}</option>`;
        }
        return `
            <select name="items[${counter}][book_id]" class="form-control book-select" data-counter="${counter}" required>
                ${options}
            </select>
            <input type="hidden" class="book-price" data-counter="${counter}" value="0">
        `;
    }

    /**
     * Menambahkan baris item baru
     */
    function addItemRow() {
        if (itemCounter >= 10) { // Batas 10 baris
            alert('Maksimal 10 item dalam satu transaksi.');
            return;
        }

        const newRow = `
            <tr id="row-${itemCounter}">
                <td>${generateBookSelect(itemCounter)}</td>
                <td class="text-end price-display" id="price-display-${itemCounter}">Rp 0.00</td>
                <td>
                    <input type="number" name="items[${itemCounter}][quantity]" class="form-control item-quantity" data-counter="${itemCounter}" value="1" min="1" required>
                </td>
                <td class="text-end subtotal-display" id="subtotal-display-${itemCounter}">Rp 0.00</td>
                <td>
                    <button type="button" class="btn btn-sm btn-danger remove-item-btn" data-counter="${itemCounter}">Hapus</button>
                </td>
            </tr>
        `;
        document.querySelector('#transaction-items-table tbody').insertAdjacentHTML('beforeend', newRow);
        itemCounter++;
    }

    /**
     * Menghitung subtotal dan total keseluruhan
     */
    function calculateTotal() {
        let grandTotal = 0;
        document.querySelectorAll('#transaction-items-table tbody tr').forEach(row => {
            const counter = row.querySelector('.book-select').dataset.counter;
            const bookId = row.querySelector('.book-select').value;
            const quantity = parseInt(row.querySelector('.item-quantity').value) || 0;
            let price = 0;

            if (bookId && availableBooks[bookId]) {
                price = availableBooks[bookId].price;
            }

            const subtotal = price * quantity;
            grandTotal += subtotal;

            // Update tampilan
            document.getElementById(`price-display-${counter}`).textContent = `Rp ${price.toLocaleString('id-ID', { minimumFractionDigits: 2 })}`;
            document.getElementById(`subtotal-display-${counter}`).textContent = `Rp ${subtotal.toLocaleString('id-ID', { minimumFractionDigits: 2 })}`;
        });

        document.getElementById('grand-total-display').textContent = `Rp ${grandTotal.toLocaleString('id-ID', { minimumFractionDigits: 2 })}`;
    }

    // Event Listeners
    document.addEventListener('DOMContentLoaded', function() {
        // Tambahkan baris pertama saat halaman dimuat
        addItemRow();
        calculateTotal();

        // Tombol Tambah Buku
        document.getElementById('add-item-btn').addEventListener('click', addItemRow);

        // Delegasi event untuk perubahan select dan quantity, dan tombol hapus
        document.getElementById('transaction-items-table').addEventListener('change', function(e) {
            if (e.target.classList.contains('book-select') || e.target.classList.contains('item-quantity')) {
                calculateTotal();
            }
        });

        document.getElementById('transaction-items-table').addEventListener('click', function(e) {
            if (e.target.classList.contains('remove-item-btn')) {
                const counter = e.target.dataset.counter;
                document.getElementById(`row-${counter}`).remove();
                calculateTotal();
                // Tidak perlu mengurangi itemCounter karena counter digunakan sebagai ID unik
            }
        });
    });
</script>
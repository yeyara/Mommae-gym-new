<div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center;">
    
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        
        <div style="background: white; border-radius: 20px; margin: 12px; overflow: hidden;">
            
            <div style="padding: 20px 24px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">Pembayaran Produk</h3>
                <button onclick="window.location.href='{{ route('kasir.produk') }}'" 
                        style="background: none; border: none; font-size: 28px; cursor: pointer; color: #9ca3af;">&times;</button>
            </div>
            
            <div style="padding: 24px;">
                <form id="paymentForm" method="POST" action="{{ route('kasir.produk.process') }}">
                    @csrf
                    
                    <!-- Daftar Produk dengan Tombol Hapus -->
                    <div style="background: #f8fafc; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                        <h4 style="font-size: 14px; font-weight: 600; margin-bottom: 12px;">Daftar Belanja:</h4>
                        <div id="cartItemsList">
                            @foreach($cart as $item)
                            <div class="cart-item" data-produk-id="{{ $item['id'] }}" style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e5e7eb;">
                                <div style="flex: 2;">
                                    <span style="font-weight: 500;">{{ $item['nama'] }}</span>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-top: 5px;">
                                        <button type="button" onclick="updateQuantity({{ $item['id'] }}, -1)" 
                                                style="background: #e5e7eb; border: none; width: 28px; height: 28px; border-radius: 6px; cursor: pointer; font-weight: bold;">-</button>
                                        <span id="qty-{{ $item['id'] }}" style="min-width: 30px; text-align: center;">{{ $item['quantity'] }}</span>
                                        <button type="button" onclick="updateQuantity({{ $item['id'] }}, 1)" 
                                                style="background: #e5e7eb; border: none; width: 28px; height: 28px; border-radius: 6px; cursor: pointer; font-weight: bold;">+</button>
                                    </div>
                                </div>
                                <div style="flex: 1; text-align: right;">
                                    <span id="subtotal-{{ $item['id'] }}">Rp {{ number_format($item['harga'] * $item['quantity'], 0, ',', '.') }}</span>
                                </div>
                                <button type="button" onclick="removeItem({{ $item['id'] }})" 
                                        style="background: none; border: none; cursor: pointer; margin-left: 12px; color: #ef4444;">
                                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </div>
                            @endforeach
                        </div>
                        <div style="margin-top: 12px; padding-top: 12px; border-top: 2px solid #e5e7eb;">
                            <div style="display: flex; justify-content: space-between;">
                                <strong>Total:</strong>
                                <strong id="totalHargaDisplay" class="text-blue-600">Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Jumlah Bayar dengan Format Rupiah -->
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; color: #4b5563; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Jumlah Bayar</label>
                        <input type="text" id="jumlah_bayar" required
                               style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px;"
                               placeholder="Rp 0"
                               autocomplete="off">
                        <input type="hidden" id="jumlah_bayar_raw" name="jumlah_bayar">
                    </div>
                    
                    <!-- Kembalian -->
                    <div id="kembalian-box" style="background: #e6f0fa; border-radius: 12px; padding: 12px; margin-bottom: 20px; display: none;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; color: #1f2937;">Kembalian:</span>
                            <span id="kembalian" style="font-size: 18px; font-weight: 700; color: #10b981;">Rp 0</span>
                        </div>
                    </div>
                    
                    <div style="display: flex; gap: 12px;">
                        <button type="submit" id="bayarBtn"
                                style="flex: 2; background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 12px; padding: 14px; font-weight: 600; cursor: pointer;">
                            Bayar Sekarang
                        </button>
                        <button type="button" onclick="window.location.href='{{ route('kasir.produk') }}'"
                                style="flex: 1; background: #e5e7eb; color: #4b5563; border: none; border-radius: 12px; padding: 14px; font-weight: 600; cursor: pointer;">
                            Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    let totalHarga = {{ $totalHarga }};
    const jumlahBayarInput = document.getElementById('jumlah_bayar');
    const jumlahBayarRaw = document.getElementById('jumlah_bayar_raw');
    const kembalianBox = document.getElementById('kembalian-box');
    const kembalianSpan = document.getElementById('kembalian');
    const totalHargaDisplay = document.getElementById('totalHargaDisplay');
    const bayarBtn = document.getElementById('bayarBtn');
    
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    function updateTotalHarga() {
        totalHargaDisplay.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(totalHarga);
        
        // Update validasi jumlah bayar
        const jumlahBayar = parseInt(jumlahBayarRaw.value) || 0;
        const kembalian = jumlahBayar - totalHarga;
        
        if (kembalian >= 0 && totalHarga > 0) {
            kembalianBox.style.display = 'block';
            kembalianSpan.textContent = formatRupiah(kembalian);
            bayarBtn.disabled = false;
            bayarBtn.style.opacity = '1';
        } else if (totalHarga <= 0) {
            kembalianBox.style.display = 'none';
            bayarBtn.disabled = true;
            bayarBtn.style.opacity = '0.5';
        } else {
            kembalianBox.style.display = 'none';
            bayarBtn.disabled = false;
            bayarBtn.style.opacity = '1';
        }
    }
    
    function updateQuantity(produkId, perubahan) {
        fetch('{{ route("kasir.produk.cart.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ 
                produk_id: produkId, 
                quantity: perubahan 
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Refresh halaman untuk update cart
                window.location.reload();
            }
        });
    }
    
    function removeItem(produkId) {
        if (confirm('Hapus produk dari keranjang?')) {
            fetch('{{ route("kasir.produk.cart.remove") }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({ produk_id: produkId })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                }
            });
        }
    }
    
    jumlahBayarInput.addEventListener('input', function(e) {
        let value = e.target.value;
        let angka = value.replace(/[^0-9]/g, '');
        
        if (angka === '') {
            jumlahBayarInput.value = '';
            jumlahBayarRaw.value = '';
            kembalianBox.style.display = 'none';
            return;
        }
        
        let angkaInt = parseInt(angka);
        let formatted = 'Rp ' + angkaInt.toLocaleString('id-ID');
        
        jumlahBayarInput.value = formatted;
        jumlahBayarRaw.value = angkaInt;
        
        const kembalian = angkaInt - totalHarga;
        
        if (kembalian >= 0 && totalHarga > 0) {
            kembalianBox.style.display = 'block';
            kembalianSpan.textContent = formatRupiah(kembalian);
        } else {
            kembalianBox.style.display = 'none';
        }
    });
    
    // Disable tombol bayar jika keranjang kosong
    if (totalHarga <= 0) {
        bayarBtn.disabled = true;
        bayarBtn.style.opacity = '0.5';
    }
</script>
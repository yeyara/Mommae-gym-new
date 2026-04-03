<!-- Modal Background (Overlay) -->
<div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center;">
    
   <!-- Modal Container -->
<div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        
        <!-- Modal Body -->
        <div style="padding: 24px;">
            <form id="memberForm" method="POST" action="{{ route('kasir.membership.process') }}">
                @csrf
                
                <!-- Nama Lengkap -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #000000; font-size: 14px; font-weight: 500; margin-bottom: 8px;">
                        Nama Lengkap <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="nama_member" required
                           style="width: 100%; padding: 12px 16px; border: 2px solid #ffffff; border-radius: 12px; font-size: 14px; transition: all 0.3s; background: white;"
                           placeholder="Masukkan nama lengkap">
                </div>
                
                <!-- No HP -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #000000; font-size: 14px; font-weight: 500; margin-bottom: 8px;">
                        Nomor HP <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" name="no_hp" required
                           style="width: 100%; padding: 12px 16px; border: 2px solid #ffffff; border-radius: 12px; font-size: 14px; background: white;"
                           placeholder="Masukkan No. Hp">
                </div>
                
                <!-- Daftar Paket dengan Tombol X dan Dropdown -->
                <div style="background: #f8fafc; border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h4 style="font-size: 14px; font-weight: 600; color: #1f2937; margin: 0;">Paket yang dipilih:</h4>
                        <button type="button" onclick="tambahPaketBaru()" 
                                style="background: #04b41c; color: white; border: none; border-radius: 8px; padding: 4px 12px; font-size: 12px; cursor: pointer;">
                            + Tambah Paket
                        </button>
                    </div>
                    
                    <div id="paketList">
                        @foreach($carts as $index => $cart)
                        <div class="paket-item" data-cart-id="{{ $cart->id }}" style="display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e5e7eb; margin-bottom: 8px;">
                            <div style="flex: 1;">
                                <select name="paket_id[]" class="paket-select" onchange="updateHarga(this)" 
                                        style="width: 100%; padding: 8px 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: white; font-size: 13px;">
                                    @foreach($pakets as $paket)
                                    <option value="{{ $paket->id }}" data-harga="{{ $paket->harga }}" 
                                        {{ $paket->id == $cart->paket_id ? 'selected' : '' }}>
                                        {{ $paket->nama_paket }} - Rp {{ number_format($paket->harga, 0, ',', '.') }}
                                    </option>
                                    @endforeach
                                </select>
                                <p class="paket-harga" style="font-size: 12px; color: #3b82f6; margin: 5px 0 0 0;">
                                    Rp {{ number_format($cart->paket->harga, 0, ',', '.') }}
                                </p>
                            </div>
                            <button type="button" onclick="hapusPaket(this)" 
                                    style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px; margin-left: 10px;">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                                    <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    
                    <!-- Total Harga -->
                    <div style="margin-top: 12px; padding-top: 12px; border-top: 2px solid #e5e7eb;">
                        <div style="display: flex; justify-content: space-between; align-items: center;">
                            <span style="font-weight: 600; color: #1f2937;">Total Harga:</span>
                            <span id="totalHarga" style="font-size: 18px; font-weight: 700; color: #3b82f6;">
                                Rp {{ number_format($totalHarga, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div style="display: flex; gap: 12px;">
                    <button type="submit" 
                            style="flex: 2; background: linear-gradient(135deg, #04b41c, #04b41c); color: white; border: none; border-radius: 12px; padding: 14px; font-weight: 600; cursor: pointer;">
                        Lanjut ke Pembayaran
                    </button>
                    <button type="button" onclick="window.location.href='{{ route('kasir.membership.paket') }}'"
                            style="flex: 1; background: #ffffff; color: #000000; border: none; border-radius: 12px; padding: 14px; font-weight: 600; cursor: pointer;">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Data paket dari Laravel
    const paketOptions = [
        @foreach($pakets as $paket)
        {
            id: {{ $paket->id }},
            nama: '{{ $paket->nama_paket }}',
            harga: {{ $paket->harga }},
            harga_format: 'Rp {{ number_format($paket->harga, 0, ',', '.') }}'
        },
        @endforeach
    ];
    
    let paketCounter = {{ count($carts) }};
    
    function tambahPaketBaru() {
        paketCounter++;
        
        const paketItem = document.createElement('div');
        paketItem.className = 'paket-item';
        paketItem.style.cssText = 'display: flex; justify-content: space-between; align-items: center; padding: 8px 0; border-bottom: 1px solid #e5e7eb; margin-bottom: 8px;';
        
        let options = '';
        paketOptions.forEach(paket => {
            options += `<option value="${paket.id}" data-harga="${paket.harga}">${paket.nama} - ${paket.harga_format}</option>`;
        });
        
        paketItem.innerHTML = `
            <div style="flex: 1;">
                <select name="paket_id[]" class="paket-select" onchange="updateHarga(this)" 
                        style="width: 100%; padding: 8px 12px; border: 1px solid #e5e7eb; border-radius: 8px; background: white; font-size: 13px;">
                    ${options}
                </select>
                <p class="paket-harga" style="font-size: 12px; color: #3b82f6; margin: 5px 0 0 0;">
                    Rp 0
                </p>
            </div>
            <button type="button" onclick="hapusPaket(this)" 
                    style="background: none; border: none; color: #ef4444; cursor: pointer; padding: 5px; margin-left: 10px;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </button>
        `;
        
        document.getElementById('paketList').appendChild(paketItem);
        
        // Trigger update harga untuk paket baru
        const select = paketItem.querySelector('.paket-select');
        if (select) updateHarga(select);
    }
    
    function hapusPaket(button) {
        button.closest('.paket-item').remove();
        hitungTotal();
    }
    
    function updateHarga(select) {
        const selectedOption = select.options[select.selectedIndex];
        const harga = selectedOption.dataset.harga;
        const hargaFormat = new Intl.NumberFormat('id-ID').format(harga);
        
        const paketItem = select.closest('.paket-item');
        const hargaElement = paketItem.querySelector('.paket-harga');
        if (hargaElement) {
            hargaElement.textContent = 'Rp ' + hargaFormat;
        }
        
        hitungTotal();
    }
    
    function hitungTotal() {
        let total = 0;
        document.querySelectorAll('.paket-select').forEach(select => {
            const selectedOption = select.options[select.selectedIndex];
            if (selectedOption && selectedOption.dataset.harga) {
                const harga = parseInt(selectedOption.dataset.harga);
                total += harga;
            }
        });
        
        const totalElement = document.getElementById('totalHarga');
        if (totalElement) {
            totalElement.textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(total);
        }
    }
    
    // Event listener untuk semua select yang sudah ada
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.paket-select').forEach(select => {
            select.addEventListener('change', function() {
                updateHarga(this);
            });
            updateHarga(select);
        });
    });
</script>
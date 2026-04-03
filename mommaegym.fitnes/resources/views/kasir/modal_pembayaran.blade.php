<!-- Modal Background (Overlay) -->
<div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center;">
    
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        
        <div style="padding: 24px;">
            <h3 style="font-size: 24px; font-weight: 600; color: white; margin: 0 0 20px 0; text-align: center;">Pembayaran</h3>
            
            <form id="memberForm" method="POST" action="{{ route('kasir.membership.pembayaran.proses') }}">
                @csrf
                
                <!-- Info Member -->
                <div style="background: rgba(255,255,255,0.2); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                    <p style="color: white; margin: 0 0 5px 0;"><strong>Member:</strong> {{ $member->nama_member }}</p>
                    <p style="color: white; margin: 0;"><strong>No HP:</strong> {{ $member->no_hp }}</p>
                </div>
                
                <!-- Daftar Paket -->
                <div style="background: rgba(255,255,255,0.2); border-radius: 12px; padding: 16px; margin-bottom: 20px;">
                    <p style="color: white; font-weight: 600; margin: 0 0 10px 0;">Detail Transaksi:</p>
                    @foreach($transaksis as $trans)
                    <div style="display: flex; justify-content: space-between; color: white; margin-bottom: 8px;">
                        <span>{{ $trans->paket->nama_paket }}</span>
                        <span>Rp {{ number_format($trans->paket->harga, 0, ',', '.') }}</span>
                    </div>
                    @endforeach
                    <div style="border-top: 1px solid rgba(255,255,255,0.3); margin-top: 10px; padding-top: 10px; display: flex; justify-content: space-between; font-weight: 600; color: white;">
                        <span>Total:</span>
                        <span>Rp {{ number_format($total_bayar, 0, ',', '.') }}</span>
                    </div>
                </div>
                
                <!-- Metode Pembayaran -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Metode Pembayaran</label>
                    <select name="metode_pembayaran" required
                            style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px;">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                    </select>
                </div>
                
                <!-- Jumlah Bayar dengan Format Rupiah -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Jumlah Bayar</label>
                    <input type="text" id="jumlah_bayar" required
                           style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px;"
                           placeholder="Rp 0"
                           autocomplete="off">
                    <input type="hidden" id="jumlah_bayar_raw" name="jumlah_bayar">
                </div>
                
                <!-- Kembalian (live) -->
                <div id="kembalian-box" style="background: rgba(255,255,255,0.2); border-radius: 12px; padding: 16px; margin-bottom: 20px; display: none;">
                    <div style="display: flex; justify-content: space-between; color: white;">
                        <span>Kembalian:</span>
                        <span id="kembalian" style="font-weight: 700; font-size: 18px;">Rp 0</span>
                    </div>
                </div>
                
                <!-- Tombol Aksi -->
                <div style="display: flex; gap: 12px;">
                    <button type="submit" 
                            style="flex: 2; background: linear-gradient(135deg, #04b41c, #04b41c); color: white; border: none; border-radius: 12px; padding: 14px; font-weight: 600; cursor: pointer;">
                        Bayar Sekarang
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
    const totalBayar = {{ $total_bayar }};
    const jumlahBayarInput = document.getElementById('jumlah_bayar');
    const jumlahBayarRaw = document.getElementById('jumlah_bayar_raw');
    const kembalianBox = document.getElementById('kembalian-box');
    const kembalianSpan = document.getElementById('kembalian');
    
    function formatRupiah(angka) {
        return 'Rp ' + angka.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }
    
    jumlahBayarInput.addEventListener('input', function(e) {
        let value = e.target.value;
        // Hapus semua karakter non-digit
        let angka = value.replace(/[^0-9]/g, '');
        
        if (angka === '') {
            jumlahBayarInput.value = '';
            jumlahBayarRaw.value = '';
            kembalianBox.style.display = 'none';
            return;
        }
        
        // Format ke rupiah
        let angkaInt = parseInt(angka);
        let formatted = 'Rp ' + angkaInt.toLocaleString('id-ID');
        
        // Update input display
        jumlahBayarInput.value = formatted;
        jumlahBayarRaw.value = angkaInt;
        
        // Hitung kembalian
        const jumlah = angkaInt;
        const kembalian = jumlah - totalBayar;
        
        if (kembalian >= 0) {
            kembalianBox.style.display = 'block';
            kembalianSpan.textContent = formatRupiah(kembalian);
        } else {
            kembalianBox.style.display = 'none';
        }
    });
</script>
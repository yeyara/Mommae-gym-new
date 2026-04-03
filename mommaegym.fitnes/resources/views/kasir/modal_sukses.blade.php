<div style="position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; display: flex; align-items: center; justify-content: center;">
    
    <div style="background: linear-gradient(135deg, #04b41c, #04b41c); border-radius: 20px; width: 90%; max-width: 400px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        
        <div style="padding: 32px; text-align: center;">
            <!-- Icon Sukses -->
            <div style="width: 80px; height: 80px; background: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
                <svg width="50" height="50" viewBox="0 0 24 24" fill="none" stroke="#04b41c" stroke-width="2">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            
            <h3 style="font-size: 24px; font-weight: 600; color: white; margin: 0 0 10px 0;">Pembayaran Berhasil!</h3>
            <p style="color: rgba(255,255,255,0.9); margin: 0 0 20px 0;">Terima kasih, {{ $data['member']->nama_member }}</p>
            
            <!-- Detail Pembayaran -->
            <div style="background: rgba(255,255,255,0.2); border-radius: 12px; padding: 16px; margin-bottom: 20px; text-align: left;">
                <div style="display: flex; justify-content: space-between; color: white; margin-bottom: 8px;">
                    <span>Total Bayar:</span>
                    <span>Rp {{ number_format($data['total_bayar'], 0, ',', '.') }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: white; margin-bottom: 8px;">
                    <span>Metode:</span>
                    <span>{{ ucfirst($pembayaran['metode']) }}</span>
                </div>
                <div style="display: flex; justify-content: space-between; color: white;">
                    <span>Kembalian:</span>
                    <span>Rp {{ number_format($pembayaran['kembalian'], 0, ',', '.') }}</span>
                </div>
            </div>
            
            <!-- Tombol Cetak Struk & Kartu -->
            <div style="display: flex; flex-direction: column; gap: 10px;">
                <button onclick="window.open('{{ route('kasir.membership.cetak.struk', $data['member']->id) }}', '_blank')" 
                        style="width: 100%; background: white; color: #04b41c; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    🖨️ Cetak Struk
                </button>
                
                <button onclick="window.open('{{ route('kasir.membership.cetak.kartu', $data['member']->id) }}', '_blank')" 
                        style="width: 100%; background: rgba(255,255,255,0.2); color: white; border: 1px solid white; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M3 10h18M6 14h2m0 0h2m-2 0v4m4-4h2m0 0h2m-2 0v4M5 4h14a2 2 0 012 2v12a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
                    </svg>
                    🪪 Cetak Kartu Member
                </button>
                
                <button onclick="window.location.href='{{ route('kasir.membership.paket') }}'" 
                        style="width: 100%; background: rgba(255,255,255,0.2); color: white; border: 1px solid white; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    ✓ Selesai
                </button>
            </div>
        </div>
    </div>
</div>
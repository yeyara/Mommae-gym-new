<!-- MODAL DETAIL TRANSAKSI -->
<div id="modalDetail" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 500px; max-height: 90vh; overflow-y: auto; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="background: white; border-radius: 20px; margin: 12px; overflow: hidden;">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 20px; font-weight: 700; color: #1f2937; margin: 0;">Detail Transaksi</h3>
                <button onclick="closeDetailModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: #9ca3af;">&times;</button>
            </div>
            <div style="padding: 24px;">
                
                <!-- Detail untuk Membership -->
                <div id="detailMembership">
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">No. Transaksi</p>
                        <p id="detailNoTransaksi" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Waktu</p>
                        <p id="detailWaktu" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Member</p>
                        <p id="detailMember" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">No HP</p>
                        <p id="detailNoHp" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Paket</p>
                        <p id="detailPaket" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Durasi</p>
                        <p id="detailDurasi" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Masa Aktif</p>
                        <p id="detailMasaAktif" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Total Bayar</p>
                        <p id="detailTotal" style="font-weight: 700; color: #2563eb; font-size: 18px; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Status</p>
                        <p id="detailStatus" style="margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Kasir</p>
                        <p id="detailKasir" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Keterangan</p>
                        <p id="detailKeterangan" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                </div>
                
                <!-- Detail untuk Produk -->
                <div id="detailProdukRow" style="display: none;">
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Waktu</p>
                        <p id="detailWaktuProduk" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Produk</p>
                        <p id="detailProdukName" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Kategori</p>
                        <p id="detailKategori" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Harga Satuan</p>
                        <p id="detailHarga" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Jumlah</p>
                        <p id="detailJumlahProduk" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                    <div style="margin-bottom: 16px;">
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Total Harga</p>
                        <p id="detailTotalProduk" style="font-weight: 700; color: #2563eb; font-size: 18px; margin: 4px 0 0;">-</p>
                    </div>
                    <div>
                        <p style="color: #6b7280; font-size: 12px; margin: 0;">Kasir</p>
                        <p id="detailKasirProduk" style="font-weight: 600; color: #1f2937; margin: 4px 0 0;">-</p>
                    </div>
                </div>
                
                <div style="margin-top: 24px;">
                    <button onclick="closeDetailModal()" 
                            style="width: 100%; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
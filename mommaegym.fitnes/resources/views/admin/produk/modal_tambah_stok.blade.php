<!-- MODAL TAMBAH STOK -->
<div id="modalTambahStok" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 400px; padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 20px; font-weight: 700; color: white; margin: 0;">Tambah Stok</h3>
            <button onclick="closeModalTambahStok()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: white; line-height: 1;">&times;</button>
        </div>
        
        <form method="POST" id="tambahStokForm" action="">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Produk</label>
                <p id="stok_nama_produk" style="background: rgba(255,255,255,0.2); padding: 12px; border-radius: 8px; color: white; margin: 0;"></p>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Jumlah Stok Tambahan</label>
                <input type="number" name="jumlah_stok" id="jumlah_stok" required min="1"
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white; outline: none;"
                       placeholder="Masukkan jumlah stok">
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" 
                        style="flex: 2; background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                    Tambah Stok
                </button>
                <button type="button" onclick="closeModalTambahStok()"
                        style="flex: 1; background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.5); border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
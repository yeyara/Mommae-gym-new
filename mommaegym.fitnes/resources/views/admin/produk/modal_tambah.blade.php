<!-- MODAL TAMBAH PRODUK -->
<div id="modalTambah" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px; padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 20px; font-weight: 700; color: white; margin: 0;">Tambah Produk</h3>
            <button onclick="closeModalTambah()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: white;">&times;</button>
        </div>
        
        <form method="POST" action="{{ route('admin.produk.store') }}">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Nama Produk</label>
                <input type="text" name="nama_produk" id="nama_produk" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;"
                       placeholder="Contoh: Air Mineral">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Kategori</label>
                <select name="kategori" id="kategori" required
                        style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;">
                    <option value="">Pilih Kategori</option>
                    <option value="Minuman">Minuman</option>
                    <option value="Minuman Isotonik">Minuman Isotonik</option>
                    <option value="Minuman Berenergi">Minuman Berenergi</option>
                    <option value="Whey Protein">Whey Protein</option>
                </select>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Harga (Rp)</label>
                <input type="number" name="harga_produk" id="harga_produk" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;"
                       placeholder="5000">
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Stok Awal</label>
                <input type="number" name="stok_produk" id="stok_produk" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;"
                       placeholder="100">
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" 
                        style="flex: 2; background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Simpan
                </button>
                <button type="button" onclick="closeModalTambah()"
                        style="flex: 1; background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.5); border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>
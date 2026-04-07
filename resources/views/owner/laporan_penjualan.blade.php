@extends('layouts.owner')

@section('title', 'Laporan Penjualan')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Laporan Penjualan Produk</h1>
    </div>
    <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
        <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<!-- Tabel Transaksi Produk -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Transaksi Penjualan Produk</h2>
    
    <!-- Filter & Export -->
    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; align-items: flex-end;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
                <path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
            </svg>
            <input type="date" id="filterTanggal" class="border-none focus:outline-none text-sm py-1 bg-transparent" style="width: 130px;">
        </div>
        
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
                <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            <select id="filterProduk" class="border-none focus:outline-none text-sm py-1 bg-transparent">
                <option value="">Semua Produk</option>
                @foreach($produks as $produk)
                <option value="{{ $produk->id }}">{{ $produk->nama_produk }}</option>
                @endforeach
            </select>
        </div>
        
        <button onclick="filterData()" 
                style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; font-size: 13px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M3 6h18M6 12h12M10 18h4"/>
            </svg>
            Filter
        </button>
        
        <!-- Tombol Export -->
<div style="display: flex; gap: 10px;">
    <form method="POST" action="{{ route('owner.laporan.penjualan.export.excel') }}" style="display: inline;">
        @csrf
        <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
        <input type="hidden" name="produk_id" value="{{ request('produk_id') }}">
        <button type="submit" 
                style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; font-size: 13px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 3v12m0 0l-3-3m3 3l3-3M5 21h14"/>
            </svg>
            Export Excel
        </button>
    </form>
    
    <form method="POST" action="{{ route('owner.laporan.penjualan.export.pdf') }}" style="display: inline;">
        @csrf
        <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
        <input type="hidden" name="produk_id" value="{{ request('produk_id') }}">
        <button type="submit" 
                style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; font-size: 13px;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 3v12"/>
            </svg>
            Export PDF
        </button>
    </form>
</div>
    
    <!-- Table Produk -->
<div class="overflow-x-auto" style="width: 100%; margin: 0; padding: 0;">
    <table style="width: 100%; border-collapse: collapse; table-layout: auto;">
        <thead>
            <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">No</th>
                <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Waktu</th>
                <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Jumlah</th>
                <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Produk</th>
                <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Total</th>
                <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Kasir</th>
                <th style="padding: 16px 16px; text-align: center; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Aksi</th>
              
        </thead>
        <tbody id="produkTable">
            @foreach($transaksiProduk as $index => $trans)
            <tr style="border-bottom: 1px solid #f1f5f9;">
                <td style="padding: 16px 16px; font-size: 14px; color: #334155; white-space: nowrap;">{{ $index + 1 }}</td>
                <td style="padding: 16px 16px; font-size: 14px; color: #4b5563; white-space: nowrap;">{{ \Carbon\Carbon::parse($trans->created_at)->format('d/m/Y H:i') }}</td>
                <td style="padding: 16px 16px; font-size: 14px; color: #4b5563; white-space: nowrap;">{{ $trans->jumlah_produk }}</td>
                <td style="padding: 16px 16px; font-size: 14px; color: #4b5563; white-space: nowrap;">{{ $trans->produk->nama_produk ?? '-' }}</td>
                <td style="padding: 16px 16px; font-size: 14px; font-weight: 600; color: #2563eb; white-space: nowrap;">Rp {{ number_format($trans->total_harga, 0, ',', '.') }}</td>
                <td style="padding: 16px 16px; font-size: 14px; color: #4b5563; white-space: nowrap;">{{ $trans->user->name ?? '-' }}</td>
                <td style="padding: 16px 16px; text-align: center; white-space: nowrap;">
                    <button onclick="detailProduk({{ $trans->id }})" 
                            style="background: #dbeafe; color: #2563eb; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                        </svg>
                    </button>
                </td>
              
            @endforeach
        </tbody>
    </table>
</div>
    @if(count($transaksiProduk) == 0)
    <div style="text-align: center; padding: 40px;">
        <p style="color: #94a3b8;">Belum ada transaksi penjualan produk</p>
    </div>
    @endif
</div>

<!-- Modal Detail Produk -->
<div id="modalDetail" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px;">
        <div style="background: white; border-radius: 20px; margin: 12px;">
            <div style="padding: 20px 24px; border-bottom: 1px solid #e5e7eb; display: flex; justify-content: space-between;">
                <h3 style="font-size: 20px; font-weight: 700;">Detail Transaksi Produk</h3>
                <button onclick="closeModal()" style="background: none; border: none; font-size: 28px;">&times;</button>
            </div>
            <div style="padding: 24px;">
                <div style="margin-bottom: 16px;">
                    <p style="color: #6b7280; font-size: 12px;">Waktu</p>
                    <p id="detailWaktu" style="font-weight: 600;">-</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="color: #6b7280; font-size: 12px;">Produk</p>
                    <p id="detailProduk" style="font-weight: 600;">-</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="color: #6b7280; font-size: 12px;">Kategori</p>
                    <p id="detailKategori" style="font-weight: 600;">-</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="color: #6b7280; font-size: 12px;">Harga Satuan</p>
                    <p id="detailHarga" style="font-weight: 600;">-</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="color: #6b7280; font-size: 12px;">Jumlah</p>
                    <p id="detailJumlah" style="font-weight: 600;">-</p>
                </div>
                <div style="margin-bottom: 16px;">
                    <p style="color: #6b7280; font-size: 12px;">Total Harga</p>
                    <p id="detailTotal" style="font-weight: 700; color: #2563eb; font-size: 18px;">-</p>
                </div>
                <div>
                    <p style="color: #6b7280; font-size: 12px;">Kasir</p>
                    <p id="detailKasir" style="font-weight: 600;">-</p>
                </div>
                <button onclick="closeModal()" style="width: 100%; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 12px; padding: 12px; margin-top: 20px;">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
    function filterData() {
        let tanggal = document.getElementById('filterTanggal').value;
        let produk = document.getElementById('filterProduk').value;
        let url = new URL(window.location.href);
        
        if (tanggal) url.searchParams.set('tanggal', tanggal);
        else url.searchParams.delete('tanggal');
        
        if (produk) url.searchParams.set('produk_id', produk);
        else url.searchParams.delete('produk_id');
        
        window.location.href = url.toString();
    }
    
    function detailProduk(id) {
        fetch('/owner/laporan/penjualan/detail-produk/' + id)
            .then(response => response.json())
            .then(data => {
                document.getElementById('detailWaktu').innerText = data.waktu;
                document.getElementById('detailProduk').innerText = data.produk;
                document.getElementById('detailKategori').innerText = data.kategori;
                document.getElementById('detailHarga').innerText = data.harga;
                document.getElementById('detailJumlah').innerText = data.jumlah;
                document.getElementById('detailTotal').innerText = data.total;
                document.getElementById('detailKasir').innerText = data.kasir;
                document.getElementById('modalDetail').style.display = 'flex';
            });
    }
    
    function closeModal() {
        document.getElementById('modalDetail').style.display = 'none';
    }
</script>
@endsection
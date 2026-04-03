@extends('layouts.admin')

@section('title', 'Kelola Transaksi')

@section('content')
<!-- Filter Section -->
<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 24px; flex-wrap: wrap;">
    <!-- Filter Tanggal -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
            <path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
        </svg>
        <input type="date" id="filterTanggal" class="border-none focus:outline-none text-sm py-1 bg-transparent" value="{{ request('tanggal') }}" style="color: #1f2937; width: 130px;">
    </div>
    
    <!-- Filter Jenis -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
            <path d="M4 6h16M4 12h16M4 18h16"/>
        </svg>
        <select id="filterJenis" class="border-none focus:outline-none text-sm py-1 bg-transparent" style="color: #1f2937;">
            <option value="">Semua Transaksi</option>
            <option value="membership">Membership</option>
            <option value="produk">Penjualan Produk</option>
        </select>
    </div>
    
    <!-- Tombol Filter -->
    <button onclick="filterData()" 
            style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; font-size: 13px; transition: all 0.2s;"
            onmouseover="this.style.transform='scale(1.02)'"
            onmouseout="this.style.transform='scale(1)'">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 6h18M6 12h12M10 18h4"/>
        </svg>
        Filter
    </button>
    
    <!-- Tombol Reset -->
    <button onclick="resetFilter()" 
            style="background: white; color: #4b5563; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500; font-size: 13px; transition: all 0.2s;"
            onmouseover="this.style.backgroundColor='#f1f5f9'"
            onmouseout="this.style.backgroundColor='white'">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
        </svg>
        Reset
    </button>
</div>

<!-- Tabel Transaksi Membership -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0; margin-bottom: 30px;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Transaksi Membership</h2>
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Waktu</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Member</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Paket</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Total</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Kasir</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Status</th>
                    <th style="padding: 16px 16px; text-align: center; font-size: 13px; font-weight: 600; color: #475569;">Aksi</th>
                
            </thead>
            <tbody id="membershipTable">
                @foreach($transaksiMembership as $index => $trans)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#fafbff'" 
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-size: 14px; color: #4b5563;">{{ \Carbon\Carbon::parse($trans->created_at)->format('d/m/Y H:i') }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a;">{{ $trans->member->nama_member ?? '-' }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $trans->paket->nama_paket ?? '-' }}</td>
                    <td style="padding: 16px 16px; font-weight: 600; color: #2563eb;">Rp {{ number_format($trans->total_bayar, 0, ',', '.') }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $trans->user->name ?? '-' }}</td>
                    <td style="padding: 16px 16px;">
                        @if($trans->status_member == 'aktif')
                            <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">🟢 Aktif</span>
                        @else
                            <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">🔴 Expired</span>
                        @endif
                    </td>
                    <td style="padding: 16px 16px; text-align: center;">
                        <button onclick="openDetailModal({{ $trans->id }}, 'membership')" 
                                style="background: #dbeafe; color: #2563eb; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                title="Detail Transaksi">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(count($transaksiMembership) == 0)
    <div style="text-align: center; padding: 40px;">
        <p style="color: #94a3b8;">Belum ada transaksi membership</p>
    </div>
    @endif
</div>

<!-- Tabel Transaksi Penjualan Produk -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">🛒 Transaksi Penjualan Produk</h2>
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Waktu</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Produk</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Jumlah</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Total</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Kasir</th>
                    <th style="padding: 16px 16px; text-align: center; font-size: 13px; font-weight: 600; color: #475569;">Aksi</th>
                  
            </thead>
            <tbody id="produkTable">
                @foreach($transaksiProduk as $index => $trans)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#fafbff'" 
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-size: 14px; color: #4b5563;">{{ \Carbon\Carbon::parse($trans->created_at)->format('d/m/Y H:i') }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a;">{{ $trans->produk->nama_produk ?? '-' }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $trans->jumlah_produk }}</td>
                    <td style="padding: 16px 16px; font-weight: 600; color: #2563eb;">Rp {{ number_format($trans->total_harga, 0, ',', '.') }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $trans->user->name ?? '-' }}</td>
                    <td style="padding: 16px 16px; text-align: center;">
                        <button onclick="openDetailModal({{ $trans->id }}, 'produk')" 
                                style="background: #dbeafe; color: #2563eb; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                title="Detail Transaksi">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                        </button>
                    </td>
                </tr>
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

<!-- INCLUDE MODAL DETAIL -->
@include('admin.transaksi.modal_detail')

<script>
    function filterData() {
        let tanggal = document.getElementById('filterTanggal').value;
        let jenis = document.getElementById('filterJenis').value;
        let url = new URL(window.location.href);
        
        if (tanggal) url.searchParams.set('tanggal', tanggal);
        else url.searchParams.delete('tanggal');
        
        if (jenis) url.searchParams.set('jenis', jenis);
        else url.searchParams.delete('jenis');
        
        window.location.href = url.toString();
    }
    
    function resetFilter() {
        window.location.href = "{{ route('admin.transaksi') }}";
    }
    
    function openDetailModal(id, tipe) {
        fetch('/admin/transaksi/detail/' + id + '?tipe=' + tipe)
            .then(response => response.json())
            .then(data => {
                if (tipe === 'membership') {
                    document.getElementById('detailNoTransaksi').innerText = data.id;
                    document.getElementById('detailWaktu').innerText = data.waktu;
                    document.getElementById('detailMember').innerText = data.member;
                    document.getElementById('detailNoHp').innerText = data.no_hp;
                    document.getElementById('detailPaket').innerText = data.paket;
                    document.getElementById('detailDurasi').innerText = data.durasi;
                    document.getElementById('detailMasaAktif').innerText = data.masa_aktif;
                    document.getElementById('detailTotal').innerText = data.total;
                    document.getElementById('detailStatus').innerHTML = data.status === 'aktif' ? 
                        '<span style="background:#d1fae5; color:#065f46; padding:4px 12px; border-radius:20px;">🟢 Aktif</span>' : 
                        '<span style="background:#fee2e2; color:#991b1b; padding:4px 12px; border-radius:20px;">🔴 Expired</span>';
                    document.getElementById('detailKasir').innerText = data.kasir;
                    document.getElementById('detailKeterangan').innerText = data.keterangan;
                    document.getElementById('detailProduk').parentElement.style.display = 'none';
                    document.getElementById('detailJumlah').parentElement.style.display = 'none';
                    document.getElementById('detailMembership').style.display = 'block';
                } else {
                    document.getElementById('detailProduk').innerText = data.produk;
                    document.getElementById('detailJumlah').innerText = data.jumlah;
                    document.getElementById('detailTotalProduk').innerText = data.total;
                    document.getElementById('detailWaktuProduk').innerText = data.waktu;
                    document.getElementById('detailKasirProduk').innerText = data.kasir;
                    document.getElementById('detailMembership').style.display = 'none';
                    document.getElementById('detailProdukRow').style.display = 'flex';
                }
                document.getElementById('modalDetail').style.display = 'flex';
            });
    }
    
    function closeDetailModal() {
        document.getElementById('modalDetail').style.display = 'none';
    }
</script>
@endsection
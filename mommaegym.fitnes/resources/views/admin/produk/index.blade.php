@extends('layouts.admin')

@section('title', 'Kelola Produk')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola Produk</h1>
    <button onclick="openModalTambah()" 
            style="background: linear-gradient(135deg, #22a810, #22a810); color: white; border: none; border-radius: 12px; padding: 10px 20px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Produk
    </button>
</div>

@if(session('success'))
<div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
    <span>{{ session('success') }}</span>
    <button onclick="this.parentElement.remove()" class="text-green-700 font-bold">&times;</button>
</div>
@endif

@if(session('error'))
<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-4 flex items-center justify-between">
    <span>{{ session('error') }}</span>
    <button onclick="this.parentElement.remove()" class="text-red-700 font-bold">&times;</button>
</div>
@endif

<!-- Tabel Produk -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Nama Produk</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Kategori</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Harga</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Stok</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Status</th>
                    <th style="padding: 16px 16px; text-align: center; font-size: 13px; font-weight: 600; color: #475569;">Aksi</th>
                 </tr>
            </thead>
            <tbody>
                @foreach($produks as $index => $produk)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#fafbff'" 
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a;">{{ $produk->nama_produk }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $produk->kategori }}</td>
                    <td style="padding: 16px 16px; font-weight: 600; color: #2563eb;">Rp {{ number_format($produk->harga_produk, 0, ',', '.') }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #475569;">{{ $produk->stok_produk }}</td>
                    <td style="padding: 16px 16px;">
                        @if($produk->stok_produk > 0)
                            <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">🟢 Aman</span>
                        @else
                            <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">🔴 Minus</span>
                        @endif
                    </td>
                    <td style="padding: 16px 16px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <!-- ICON TAMBAH STOK -->
                            <button onclick="openModalTambahStok({{ $produk->id }}, '{{ $produk->nama_produk }}')" 
                                    style="background: #dbeafe; color: #2563eb; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                    title="Tambah Stok">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                </svg>
                            </button>
                            <!-- ICON EDIT -->
                            <button onclick="openModalEdit({{ $produk->id }}, '{{ $produk->nama_produk }}', '{{ $produk->kategori }}', {{ $produk->harga_produk }})" 
                                    style="background: #c7e1fe; color: #069dd9; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                    title="Edit Produk">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <!-- ICON HAPUS -->
                            <form action="{{ route('admin.produk.destroy', $produk->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus produk {{ $produk->nama_produk }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        style="background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                        title="Hapus Produk">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    
    @if(count($produks) == 0)
    <div style="text-align: center; padding: 60px 20px;">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin: 0 auto 16px;">
            <path d="M20 7h-4.18A3 3 0 0016 5.18V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v1.18A3 3 0 008.18 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/>
        </svg>
        <p style="color: #94a3b8;">Belum ada produk. Klik "Tambah Produk" untuk menambahkan.</p>
    </div>
    @endif
</div>

<!-- INCLUDE MODAL -->
@include('admin.produk.modal_tambah')
@include('admin.produk.modal_edit')
@include('admin.produk.modal_tambah_stok')

<script>
    function openModalTambah() {
        document.getElementById('modalTambah').style.display = 'flex';
        document.getElementById('nama_produk').value = '';
        document.getElementById('kategori').value = '';
        document.getElementById('harga_produk').value = '';
        document.getElementById('stok_produk').value = '';
    }
    
    function closeModalTambah() {
        document.getElementById('modalTambah').style.display = 'none';
    }
    
    function openModalEdit(id, nama, kategori, harga) {
        document.getElementById('modalEdit').style.display = 'flex';
        document.getElementById('editForm').action = "/admin/produk/" + id;
        document.getElementById('edit_nama_produk').value = nama;
        document.getElementById('edit_kategori').value = kategori;
        document.getElementById('edit_harga_produk').value = harga;
    }
    
    function closeModalEdit() {
        document.getElementById('modalEdit').style.display = 'none';
    }
    
    function openModalTambahStok(id, nama) {
        document.getElementById('modalTambahStok').style.display = 'flex';
        document.getElementById('tambahStokForm').action = "/admin/produk/" + id + "/tambah-stok";
        document.getElementById('stok_nama_produk').innerText = nama;
        document.getElementById('jumlah_stok').value = '';
    }
    
    function closeModalTambahStok() {
        document.getElementById('modalTambahStok').style.display = 'none';
    }
</script>
@endsection
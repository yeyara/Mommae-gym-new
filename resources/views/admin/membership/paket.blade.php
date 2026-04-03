@extends('layouts.admin')

@section('title', 'Kelola Paket')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola Paket Membership</h1>
    <button onclick="openModal()" 
            style="background: linear-gradient(135deg, #22a810, #22a810); color: white; border: none; border-radius: 12px; padding: 10px 20px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Tambah Paket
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

<!-- Tabel Paket -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Nama Paket</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Durasi</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Harga</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Status</th>
                    <th style="padding: 16px 16px; text-align: center; font-size: 13px; font-weight: 600; color: #475569;">Aksi</th>
                   </tr>
            </thead>
            <tbody>
                @foreach($pakets as $index => $paket)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#fafbff'" 
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a;">{{ $paket->nama_paket }}</td>
                    <td style="padding: 16px 16px; color: #475569;">
                        <span style="background: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-size: 12px;">{{ $paket->durasi_hari }} hari</span>
                    </td>
                    <td style="padding: 16px 16px; font-weight: 600; color: #2563eb;">Rp {{ number_format($paket->harga, 0, ',', '.') }}</td>
                    <td style="padding: 16px 16px;">
                        @php
                            $isActive = $paket->is_active ?? true;
                        @endphp
                        <button onclick="toggleStatus({{ $paket->id }}, {{ $isActive ? 'false' : 'true' }})" 
                                style="background: {{ $isActive ? '#d1fae5' : '#fee2e2' }}; color: {{ $isActive ? '#065f46' : '#991b1b' }}; border: none; border-radius: 20px; padding: 6px 16px; font-size: 12px; font-weight: 500; cursor: pointer; transition: all 0.2s;">
                            {{ $isActive ? '🟢 Aktif' : '🔴 Nonaktif' }}
                        </button>
                    </td>
                    <td style="padding: 16px 16px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <!-- ICON EDIT -->
                            <button onclick="editPaket({{ $paket->id }}, '{{ $paket->nama_paket }}', {{ $paket->durasi_hari }}, {{ $paket->harga }})" 
                                    style="background: #c7e1fe; color: #069dd9; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                    title="Edit Paket">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                </svg>
                            </button>
                            <!-- ICON HAPUS -->
                            <form action="{{ route('admin.membership.paket.destroy', $paket->id) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="submit" onclick="return confirm('Yakin ingin menghapus paket {{ $paket->nama_paket }}?')" 
                                        style="background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                        title="Hapus Paket">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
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
    
    @if(count($pakets) == 0)
    <div style="text-align: center; padding: 60px 20px;">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin: 0 auto 16px;">
            <path d="M20 7h-4.18A3 3 0 0016 5.18V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v1.18A3 3 0 008.18 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"></path>
        </svg>
        <p style="color: #94a3b8;">Belum ada paket membership. Klik "Tambah Paket" untuk menambahkan.</p>
    </div>
    @endif
</div>

<!-- MODAL POP UP TAMBAH/EDIT PAKET (TANPA PUTIH DI DALAM) -->
<div id="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px; padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 id="modalTitle" style="font-size: 20px; font-weight: 700; color: white; margin: 0;">Tambah Paket</h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: white; line-height: 1; transition: opacity 0.2s;" onmouseover="this.style.opacity='0.7'" onmouseout="this.style.opacity='1'">&times;</button>
        </div>
        <!-- TEMPAT ERROR VALIDASI -->
<div id="errorMessages" style="display: none; background: #fee2e2; border-left: 4px solid #ef4444; padding: 12px; border-radius: 12px; margin-bottom: 20px;">
    <ul id="errorList" style="margin: 0; padding-left: 20px; color: #991b1b; font-size: 13px;"></ul>
</div>
        
        <form id="paketForm" method="POST">
            @csrf
            <input type="hidden" id="method" name="_method" value="POST">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Nama Paket</label>
                <input type="text" name="nama_paket" id="nama_paket" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white; outline: none; transition: all 0.2s;"
                       placeholder="Contoh: 1 Bulan">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Durasi (hari)</label>
                <input type="number" name="durasi_hari" id="durasi_hari" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white; outline: none;"
                       placeholder="30">
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Harga (Rp)</label>
                <input type="number" name="harga" id="harga" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white; outline: none;"
                       placeholder="150000">
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" 
                        style="flex: 2; background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                    Simpan
                </button>
                <button type="button" onclick="closeModal()"
                        style="flex: 1; background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.5); border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer; transition: all 0.2s;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        const modal = document.getElementById('modal');
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerText = 'Tambah Paket';
        document.getElementById('paketForm').action = "{{ route('admin.membership.paket.store') }}";
        document.getElementById('method').value = 'POST';
        document.getElementById('nama_paket').value = '';
        document.getElementById('durasi_hari').value = '';
        document.getElementById('harga').value = '';
        document.getElementById('errorMessages').style.display = 'none';
    }
    
    function editPaket(id, nama, durasi, harga) {
        const modal = document.getElementById('modal');
        modal.style.display = 'flex';
        document.getElementById('modalTitle').innerText = 'Edit Paket';
        document.getElementById('paketForm').action = "/admin/membership/paket/" + id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('nama_paket').value = nama;
        document.getElementById('durasi_hari').value = durasi;
        document.getElementById('harga').value = harga;
    }
    
    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }
    
    function toggleStatus(paketId, newStatus) {
        fetch('/admin/membership/paket/' + paketId + '/toggle-status', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ is_active: newStatus })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal mengubah status: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }

</script>
@endsection
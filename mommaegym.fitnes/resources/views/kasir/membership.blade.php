@extends('layouts.kasir')

@section('title', 'Membership')

@section('content')
    <!-- Header -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Manajemen Member</h1>
        </div>
        <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
            <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Toast Notifikasi -->
    @if(session('success'))
    <div id="toast" style="position: fixed; top: 20px; right: 20px; background-color: #10b981; color: white; padding: 16px 24px; border-radius: 12px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.2); z-index: 9999; animation: slideIn 0.3s ease;">
        <div class="flex items-center gap-3">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <span style="font-weight: 500;">{{ session('success') }}</span>
        </div>
    </div>
    <script>
        setTimeout(function() {
            document.getElementById('toast').style.display = 'none';
        }, 3000);
    </script>
    @endif

    <!-- Grid 2 Kolom: Form Tambah (kiri) & Daftar Member (kanan) -->
    <div style="display: grid; grid-template-columns: 1fr 2fr; gap: 24px;">
        <!-- Kolom Kiri: Form Tambah Member -->
        <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
            <h3 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0 0 20px 0;">Tambah Member Baru</h3>
            
            <form method="POST" action="{{ route('kasir.membership.store') }}">
                @csrf
                
                <!-- Nama Member -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #4b5563; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Nama Lengkap</label>
                    <input type="text" name="nama_member" value="{{ old('nama_member') }}" required
                           style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#3b82f6'"
                           onblur="this.style.borderColor='#e5e7eb'"
                           placeholder="Masukkan nama lengkap">
                    @error('nama_member')
                        <p style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Nomor HP -->
                <div style="margin-bottom: 24px;">
                    <label style="display: block; color: #4b5563; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Nomor HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp') }}" required
                           style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px; transition: all 0.3s; outline: none;"
                           onfocus="this.style.borderColor='#3b82f6'"
                           onblur="this.style.borderColor='#e5e7eb'"
                           placeholder="08123456789">
                    @error('no_hp')
                        <p style="color: #ef4444; font-size: 12px; margin-top: 5px;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Tombol Simpan -->
                <button type="submit" 
                        style="width: 100%; background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 12px; padding: 14px; font-size: 16px; font-weight: 600; cursor: pointer; transition: all 0.3s; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);">
                    <span style="display: flex; align-items: center; justify-content: center; gap: 8px;">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Member
                    </span>
                </button>
            </form>
        </div>

        <!-- Kolom Kanan: Daftar Member -->
        <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                <h3 style="font-size: 20px; font-weight: 600; color: #1f2937; margin: 0;">Daftar Member</h3>
                <span style="background-color: #dbeafe; color: #1e40af; padding: 4px 12px; border-radius: 9999px; font-size: 14px; font-weight: 500;">Total: {{ count($members) }}</span>
            </div>

            <!-- Search Box -->
            <div style="margin-bottom: 20px;">
                <input type="text" id="searchMember" placeholder="Cari member..." 
                       style="width: 100%; padding: 12px 16px; border: 2px solid #e5e7eb; border-radius: 12px; font-size: 14px;">
            </div>

            <!-- Tabel Daftar Member -->
            <div style="overflow-x: auto; max-height: 500px; overflow-y: auto;">
                <table style="width: 100%; border-collapse: collapse;">
                    <thead style="background-color: #f9fafb; position: sticky; top: 0;">
                        <tr>
                            <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">No</th>
                            <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Nama</th>
                            <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">No HP</th>
                            <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Tgl Daftar</th>
                            <th style="padding: 12px; text-align: left; font-size: 12px; font-weight: 600; color: #6b7280; text-transform: uppercase;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="memberTable">
                        @forelse($members as $index => $member)
                        <tr style="border-bottom: 1px solid #f0f0f0; transition: background 0.2s;" onmouseover="this.style.backgroundColor='#f9fafb'" onmouseout="this.style.backgroundColor='transparent'">
                            <td style="padding: 16px 12px; color: #4b5563;">{{ $index + 1 }}</td>
                            <td style="padding: 16px 12px;">
                                <div style="font-weight: 500; color: #111827;">{{ $member->nama_member }}</div>
                            </td>
                            <td style="padding: 16px 12px; color: #6b7280;">{{ $member->no_hp }}</td>
                            <td style="padding: 16px 12px; color: #6b7280;">{{ $member->created_at->format('d/m/Y') }}</td>
                            <td style="padding: 16px 12px;">
                                <div style="display: flex; gap: 8px;">
                                    <button onclick="editMember({{ $member->id }})" 
                                            style="background-color: #dbeafe; color: #1e40af; border: none; border-radius: 8px; padding: 6px 12px; font-size: 12px; font-weight: 500; cursor: pointer;">
                                        Edit
                                    </button>
                                    <form method="POST" action="{{ route('kasir.membership.destroy', $member->id) }}" onsubmit="return confirm('Yakin ingin menghapus member ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" 
                                                style="background-color: #fee2e2; color: #991b1b; border: none; border-radius: 8px; padding: 6px 12px; font-size: 12px; font-weight: 500; cursor: pointer;">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" style="padding: 48px; text-align: center; color: #9ca3af;">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin: 0 auto 12px;">
                                    <path d="M12 4v16m8-8H4"/>
                                </svg>
                                <p>Belum ada member. Tambahkan member baru!</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Edit Member (hidden by default) -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background-color: rgba(0,0,0,0.5); z-index: 1000; align-items: center; justify-content: center;">
        <div style="background: white; border-radius: 20px; padding: 30px; width: 90%; max-width: 500px;">
            <h3 style="font-size: 24px; font-weight: 600; margin-bottom: 20px;">Edit Member</h3>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px;">Nama Member</label>
                    <input type="text" name="nama_member" id="edit_nama" required
                           style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 12px;">
                </div>

                <div style="margin-bottom: 24px;">
                    <label style="display: block; margin-bottom: 8px;">No HP</label>
                    <input type="text" name="no_hp" id="edit_nohp" required
                           style="width: 100%; padding: 12px; border: 2px solid #e5e7eb; border-radius: 12px;">
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" 
                            style="flex: 1; background: #3b82f6; color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                        Simpan
                    </button>
                    <button type="button" onclick="closeModal()"
                            style="flex: 1; background: #e5e7eb; color: #4b5563; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                        Batal
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Animation & Scripts -->
    <style>
        @keyframes slideIn {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>

    <script>
        // Search functionality
        document.getElementById('searchMember').addEventListener('keyup', function() {
            let searchText = this.value.toLowerCase();
            let rows = document.querySelectorAll('#memberTable tr');
            
            rows.forEach(row => {
                let text = row.textContent.toLowerCase();
                if (text.includes(searchText) || searchText === '') {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            });
        });

        // Edit member
        function editMember(id) {
            fetch(`/kasir/membership/${id}/edit`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('edit_nama').value = data.nama_member;
                    document.getElementById('edit_nohp').value = data.no_hp;
                    document.getElementById('editForm').action = `/kasir/membership/${id}`;
                    document.getElementById('editModal').style.display = 'flex';
                });
        }

        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
    </script>
@endsection
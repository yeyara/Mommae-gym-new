@extends('layouts.admin')

@section('title', 'Kelola User')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold text-gray-800">Kelola User</h1>
    <button onclick="openModal()" 
            style="background: linear-gradient(135deg, #22a810, #22a810); color: white; border: none; border-radius: 12px; padding: 10px 20px; cursor: pointer; display: flex; align-items: center; gap: 8px; font-weight: 600; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 4v16m8-8H4"/>
        </svg>
        Tambah User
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

<!-- Tabel User -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Username</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Nama</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Role</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Email</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No HP</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Status</th>
                    <th style="padding: 16px 16px; text-align: center; font-size: 13px; font-weight: 600; color: #475569;">Aksi</th>
                  
            </thead>
            <tbody>
                @foreach($users as $index => $user)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#fafbff'" 
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a;">{{ $user->username }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $user->name }}</td>
                    <td style="padding: 16px 16px;">
                        <select onchange="updateRole({{ $user->id }}, this.value)" 
                                style="background: #f1f5f9; border: none; border-radius: 8px; padding: 6px 12px; font-size: 13px; font-weight: 500; cursor: pointer;">
                            <option value="admin" {{ $user->role == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="kasir" {{ $user->role == 'kasir' ? 'selected' : '' }}>Kasir</option>

                        </select>
                    </td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $user->email }}</td>
                    <td style="padding: 16px 16px; color: #475569;">{{ $user->no_hp ?? '-' }}</td>
                    <td style="padding: 16px 16px;">
                        <button onclick="toggleStatus({{ $user->id }}, '{{ $user->status_users }}')" 
                                style="background: {{ $user->status_users == 'aktif' ? '#d1fae5' : '#fee2e2' }}; color: {{ $user->status_users == 'aktif' ? '#065f46' : '#991b1b' }}; border: none; border-radius: 20px; padding: 6px 16px; font-size: 12px; font-weight: 500; cursor: pointer;">
                            {{ $user->status_users == 'aktif' ? '🟢Aktif' : '🔴Nonaktif' }}
                        </button>
                    </td>
                    <td style="padding: 16px 16px; text-align: center;">
                        <div style="display: flex; gap: 8px; justify-content: center;">
                            <!-- ICON EDIT -->
                            <button onclick="editUser({{ $user->id }}, '{{ $user->username }}', '{{ $user->name }}', '{{ $user->email }}', '{{ $user->no_hp }}')" 
                                    style="background: #c7e1fe; color: #069dd9; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                    title="Edit User">
                                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                            </button>
                            <!-- ICON HAPUS -->
                            <form action="{{ route('admin.user.destroy', $user->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Yakin ingin menghapus user {{ $user->username }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" 
                                        style="background: #fee2e2; color: #dc2626; border: none; border-radius: 8px; padding: 8px; cursor: pointer; width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;"
                                        title="Hapus User">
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
    
    @if(count($users) == 0)
    <div style="text-align: center; padding: 60px 20px;">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin: 0 auto 16px;">
            <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <p style="color: #94a3b8;">Belum ada user. Klik "Tambah User" untuk menambahkan.</p>
    </div>
    @endif
</div>

<!-- MODAL TAMBAH/EDIT USER -->
<div id="modal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.6); z-index: 9999; align-items: center; justify-content: center; backdrop-filter: blur(3px);">
    <div style="background: linear-gradient(135deg, #806bf7de, rgba(8, 30, 228, 0.788)); border-radius: 20px; width: 90%; max-width: 450px; padding: 24px; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 id="modalTitle" style="font-size: 20px; font-weight: 700; color: white; margin: 0;">Tambah User</h3>
            <button onclick="closeModal()" style="background: none; border: none; font-size: 28px; cursor: pointer; color: white;">&times;</button>
        </div>
        
        <form id="userForm" method="POST">
            @csrf
            <input type="hidden" id="method" name="_method" value="POST">
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Username</label>
                <input type="text" name="username" id="username" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white; outline: none;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Nama</label>
                <input type="text" name="name" id="name" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Email</label>
                <input type="email" name="email" id="email" required
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">No HP</label>
                <input type="text" name="no_hp" id="no_hp"
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;"
                       placeholder="Contoh: 08123456789">
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Password</label>
                <input type="password" name="password" id="password"
                       style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;"
                       placeholder="Kosongkan jika tidak diubah">
            </div>
            
            <div style="margin-bottom: 24px;">
                <label style="display: block; color: white; font-size: 14px; font-weight: 500; margin-bottom: 8px;">Role</label>
                <select name="role" id="role" required
                        style="width: 100%; padding: 12px 16px; border: none; border-radius: 12px; font-size: 14px; background: white;">
                    <option value="admin">Admin</option>
                    <option value="kasir">Kasir</option>
                </select>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" 
                        style="flex: 2; background: linear-gradient(135deg, #22c55e, #16a34a); color: white; border: none; border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Simpan
                </button>
                <button type="button" onclick="closeModal()"
                        style="flex: 1; background: rgba(255,255,255,0.2); color: white; border: 1px solid rgba(255,255,255,0.5); border-radius: 12px; padding: 12px; font-weight: 600; cursor: pointer;">
                    Batal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    function openModal() {
        document.getElementById('modal').style.display = 'flex';
        document.getElementById('modalTitle').innerText = 'Tambah User';
        document.getElementById('userForm').action = "{{ route('admin.user.store') }}";
        document.getElementById('method').value = 'POST';
        document.getElementById('username').value = '';
        document.getElementById('name').value = '';
        document.getElementById('email').value = '';
        document.getElementById('no_hp').value = '';
        document.getElementById('password').value = '';
        document.getElementById('password').placeholder = 'Password (min 6 karakter)';
        document.getElementById('role').value = 'admin';
    }
    
    function editUser(id, username, name, email, no_hp) {
        document.getElementById('modal').style.display = 'flex';
        document.getElementById('modalTitle').innerText = 'Edit User';
        document.getElementById('userForm').action = "/admin/user/" + id;
        document.getElementById('method').value = 'PUT';
        document.getElementById('username').value = username;
        document.getElementById('name').value = name;
        document.getElementById('email').value = email;
        document.getElementById('no_hp').value = no_hp || '';
        document.getElementById('password').value = '';
        document.getElementById('password').placeholder = 'Kosongkan jika tidak diubah';
        document.getElementById('role').value = '{{ $user->role ?? "admin" }}';
    }
    
    function closeModal() {
        document.getElementById('modal').style.display = 'none';
    }
    
    function toggleStatus(id, currentStatus) {
        let newStatus = currentStatus == 'aktif' ? 'nonaktif' : 'aktif';
        if (confirm('Ubah status user ini menjadi ' + (newStatus == 'aktif' ? 'Aktif' : 'Nonaktif') + '?')) {
            fetch('/admin/user/' + id + '/toggle-status', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                }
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
    }
    
    function updateRole(id, role) {
        fetch('/admin/user/' + id + '/update-role', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ role: role })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Gagal mengubah role: ' + data.message);
            }
        })
        .catch(error => {
            alert('Terjadi kesalahan. Silakan coba lagi.');
        });
    }
</script>
@endsection
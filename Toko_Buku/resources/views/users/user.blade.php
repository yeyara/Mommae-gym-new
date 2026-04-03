@extends('layouts')

@section('title', 'Daftar Pengguna')

@section('content')

<style>

.main-content {
    max-width: 1000px;
    margin: 30px auto; /* Memusatkan tabel container */
    padding: 0 20px;
}

.header-section {
    display: flex;
    justify-content: space-between; /* Pisahkan judul dan tombol */
    align-items: center;
    margin-bottom: 25px;
    padding-bottom: 10px;
}

.header-section h2 {
    font-size: 2rem;
    color: #333;
}

.table-container {
    background-color: #ffffff;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
    overflow-x: auto;
}

.data-table {
    width: 100%;
    border-collapse: collapse;
    text-align: left;
}

.data-table th, .data-table td {
    padding: 15px;
    border-bottom: 1px solid #f0f0f0;
}

.data-table thead th {
    background-color: #2c3e50;
    color: #f4efef;
    font-weight: bold;
    text-transform: uppercase;
    font-size: 0.9rem;
}

.data-table tbody tr:hover {
    background-color: #f8f9fa;
}

.text-center-custom {
    text-align: center;
    font-style: italic;
    color: #6c757d;
}

.aksi-col {
    width: 1%; 
    white-space: nowrap; 
}

.button-group {
    margin-top: 30px; 
    display: flex;
    justify-content: flex-end; 
    gap: 10px; 
}

.btn-primary-custom, .btn-submit-custom, .btn-cancel-custom, .btn-danger-custom, .btn-warning-custom {
    padding: 8px 15px; 
    border: none;
    border-radius: 5px;
    font-weight: 600;
    cursor: pointer;
    transition: background-color 0.3s;
    text-decoration: none; 
    text-align: center;
    font-size: 0.9rem;
    display: inline-block;
}

/* Primary/Submit Button (Tambah User / Simpan) */
.btn-primary-custom, .btn-submit-custom {
    background-color: #007bff;
    color: white;
}

.btn-primary-custom:hover, .btn-submit-custom:hover {
    background-color: #0056b3;
}

/* Secondary Button (Batal) */
.btn-cancel-custom {
    background-color: #6c757d;
    color: white;
}

.btn-cancel-custom:hover {
    background-color: #5a6268;
}

/* Danger Button (Hapus) */
.btn-danger-custom {
    background-color: #dc3545;
    color: white;
    margin-right: 5px;
}

.btn-danger-custom:hover {
    background-color: #c82333;
}

/* Warning Button (Edit) */
.btn-warning-custom {
    background-color: #ffc107;
    color: #333;
}

.btn-warning-custom:hover {
    background-color: #e0a800;
}
</style>

<div class="main-content"> {{-- Container utama --}}
    
    <div class="header-section">
{{-- 
        <a href="{{ route('users.createuser') }}" class="btn-primary-custom">Tambah User</a>  --}}
    </div>

        <table class="data-table"> {{-- Mengganti .table --}}
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th class="aksi-col">Aksi</th> {{-- Kelas kustom untuk kolom aksi --}}
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                    <td class="aksi-col">
                        @if($user->role === 'kasir' || $user->role === 'owner')
                            {{-- Mengganti btn-danger & btn-warning dengan kelas kustom --}}
                            {{-- <a href="{{ route('users.hapususer', $user->id) }}" class="btn-danger-custom">Hapus</a>
                            <a href="{{ route('users.edituser', $user->id) }}" class="btn-warning-custom">Edit</a> --}}
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="text-center-custom">Belum ada data pengguna.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

@endsection
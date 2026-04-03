@extends('layouts')

@section('title', 'Edit Pengguna')

@section('content')

<div class="container mt-4">
    <h2>Edit Pengguna: {{ $user->name }}</h2>
    
    <form action="{{ route('users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT') {{-- Metode untuk UPDATE --}}

        <div class="mb-3">
            <label for="name" class="form-label">Nama</label>
            {{-- Menggunakan $user->name untuk memuat data lama --}}
            <input type="text" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
            @error('name') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $user->email) }}" required>
            @error('email') <div class="text-danger">{{ $message }}</div> @enderror
        </div>
        
        <div class="mb-3">
            <label for="role" class="form-label">Role</label>
            <select name="role" class="form-select" required>
                {{-- Daftar role yang tersedia --}}
                @php $roles = ['admin', 'kasir', 'owner']; @endphp 

                @foreach($roles as $role)
                    <option value="{{ $role }}" 
                        {{ old('role', $user->role) == $role ? 'selected' : '' }}>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>
            @error('role') <div class="text-danger">{{ $message }}</div> @enderror
        </div>

        {{-- Tambahkan field lain yang perlu diubah (misalnya password) --}}
        
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        <a href="{{ route('user') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>

@endsection
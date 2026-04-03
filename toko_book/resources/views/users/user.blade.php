<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite('resources/css/from.css')
</head>
<body>
    @extends('layouts')

    @section('title', 'daftar buku')

            @section('content')
    
            <div class="table-container">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($users as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->role }}</td>
                            <td>
                                @if($user->role === 'kasir' || $user->role === 'owner')
                                    <a href="{{ route('users.hapususer', $user->id) }}" class="btn btn-danger">Hapus</a>
                                    <a href="{{ route('users.edituser', $user->id) }}" class="btn btn-warning">Edit</a>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="text-center">Belum ada data pengguna.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
                @endsection
            </div>
</div>
</body>
</html>
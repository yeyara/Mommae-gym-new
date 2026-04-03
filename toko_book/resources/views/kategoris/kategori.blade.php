<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kategori Buku</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    @extends('layouts')

    @section('title', 'daftar buku')

    @section('content')
        <table class="table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Kategori</th>
                    <th>Jenis</th>
                    <th>Buku Terkait</th>
                    <th>Aksi</th> 
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $k)
                    <tr>
                        <td>{{ $k->id }}</td>
                        <td>{{ $k->nama_kategori }}</td>
                        <td>{{ $k->jenis }}</td>
                        <td>
                            @if($k->books->count() > 0)
                                <ul>
                                    @foreach($k->books as $buku)
                                        <li>{{ $buku->judul_buku }}</li>
                                    @endforeach
                                </ul>
                            @else
                                <i>Tidak ada buku</i>
                            @endif
                        </td>
                        <td> 
                            <a href="{{ route('kategori.edit', $k->id) }}" class="btn btn-warning">Edit</a>
                            
                            <form action="{{ route('kategori.destroy', $k->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus kategori {{ $k->nama_kategori }}?');">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('kategori.create', $k->id) }}" class="btn btn-kategori">tambah</a>
    @endsection 
</body>
</html>
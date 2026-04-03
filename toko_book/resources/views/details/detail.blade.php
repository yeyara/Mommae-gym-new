<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    @extends('layouts')

    @section('title', 'daftar buku')

     @section('content')

     <a href="{{ route('details.tambah') }}" class="btn btn-primary mb-3">
        + Tambah Detail Buku Baru
    </a>
     <table class="table">
        <thead>
            <tr>
                <th>Judul Buku</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($detail as $d)
            <tr>
                <td>{{ $d->book->judul_buku }}</td> 
                <td>{{ $d->stok }}</td>
                <td>Rp. {{ number_format($d->harga, 0, ',', '.') }}</td>
                <td>
                    {{-- Link Edit Detail --}}
                    <a href="{{ route('details.edit', $d->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <form action="{{ route('details.destroy', $d->id) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus detail (stok dan harga) untuk buku {{ $d->book->judul_buku }}?');">Hapus</button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">Tidak ada data detail buku.</td>
            </tr>
            @endforelse
        </tbody>
        @endsection
    </table>
</body>
</html>
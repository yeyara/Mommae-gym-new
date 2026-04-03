<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Kategori Buku</title>
    @vite('resources/css/from.css')
</head>
<body>
    <div class="main-container">
        <h1>Daftar Kategori</h1>
        
        <table border="1">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Buku Terkait</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kategori as $k)
                    <tr>
                        <td>{{ $k->id }}</td>
                        <td>{{ $k->nama_kategori }}</td>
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
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div class="button-container">
            <form action="{{ route('admin') }}">
                <button type="submit" class="btn btn-primary">Kembali</button>
            </form>
        </div>
    </div>
</body>
</html>
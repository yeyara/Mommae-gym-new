<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Owner</title>
    @vite('resources/css/from.css')
</head>
<body>
    <div class="login-container">
    <h1>Selamat datang Owner</h1>

    <h1>Data Book</h1>
    <div class="table-wrapper"></div>
    <table border="1">
        <thead>
            <tr>
                <th>ID</th>
                <th>Code buku</th>
                <th>Judul buku</th>
                <th>Penerbit</th>
                <th>Pengarang</th>
                <th>tahun terbit</th>
                <th>Cover Buku</th>
            </tr>
        </thead>
        <tbody>
            @foreach($book as $b)
                <tr>
                    <td>{{ $b->id }}</td>
                    <td>{{ $b->kode_buku }}</td>
                    <td>{{ $b->judul_buku }}</td>
                    <td>{{ $b->penerbit }}</td>
                    <td>{{ $b->pengarang }}</td>
                    <td>{{ $b->tahun_terbit }}</td>
                    <td>
                        <img src="{{ asset('storage/covers/' . $b->cover_buku) }}">
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table> <br>

    <!-- Tombol Logout -->  
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn-primary">Logout</button>
    </form>
</div>
</div>
</div>
</body>
</html>
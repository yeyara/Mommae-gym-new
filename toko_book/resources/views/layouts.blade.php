<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Buku')</title>
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<body>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Menu Utama</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ url('/admin') }}">Home</a></li>
                <li><a href="{{ url('/books/book') }}">Daftar Buku</a></li>
                <li><a href="{{ url('/users/user') }}">Daftar Pegawai</a></li>
                <li><a href="{{ url('/details/detail') }}">Detail Buku</a></li>
                <li><a href="{{ url('/kategoris/kategori') }}">Kategori Buku</a></li>
                <li><a href="{{ url('#') }}">Laporan</a></li>
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1 class="welcome-text">Selamat Datang Admin</h1>
                <div class="user-profile">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary">Logout</button>
                    </form>
                </div>
            </div>

            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

</body>
</html>
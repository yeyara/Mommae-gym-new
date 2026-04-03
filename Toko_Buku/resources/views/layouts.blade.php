<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data Buku')</title>
   @vite('resources/css/from.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<body>

    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Menu Utama</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="{{ url('/admin') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                <li><a href="{{ url('/books/book') }}"><i class="fa-solid fa-book"></i> Daftar Buku</a></li>
                <li><a href="{{ url('/user') }}"><i class="fa-solid fa-user"></i> Daftar Pegawai</a></li>
                <li><a href="{{ url('/detail') }}"><i class="fa-solid fa-circle-info"></i> Detail Buku</a></li>
                <li><a href="{{ url('/kategori') }}"><i class="fa-solid fa-tags"></i> Kategori Buku</a></li>
                <li><a href="{{ url('#') }}"><i class="fa-solid fa-chart-column"></i> Laporan</a></li>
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
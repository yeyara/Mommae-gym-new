<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard Kasir - Menu Utama</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <!-- Asumsi menggunakan Bootstrap 5 dan CSS kustom -->
   <link rel="stylesheet" href="{{ asset('css/style.css') }}">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* Gaya dasar untuk layout dashboard */
        .dashboard-container { 
            display: flex; 
            min-height: 100vh; 
            font-family: 'Inter', sans-serif;
        }
        .sidebar { 
            width: 250px; 
            background: #2c3e50; /* Dark Blue/Grey */
            color: white; 
            padding: 20px; 
            box-shadow: 4px 0 10px rgba(0,0,0,0.2);
        }
        .sidebar-header {
            border-bottom: 1px solid #34495e;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .sidebar-header h2 {
            font-size: 1.5rem;
            font-weight: 700;
        }
        .sidebar-menu li {
            margin-bottom: 10px;
        }
        .sidebar-menu a {
            display: block;
            padding: 10px 15px;
            border-radius: 8px;
            text-decoration: none;
            color: #ecf0f1;
            transition: background-color 0.2s, transform 0.1s;
            font-weight: 500;
        }
        .sidebar-menu a:hover {
            background-color: #34495e; /* Slightly lighter dark */
            transform: translateX(5px);
        }
        .main-content { 
            flex-grow: 1; 
            padding: 20px; 
            background: #ecf0f1; /* Light Grey Background */
        }
        .header { 
            display: flex; 
            justify-content: space-between; 
            align-items: center; 
            margin-bottom: 30px; 
            padding: 10px 0;
            border-bottom: 2px solid #bdc3c7;
        }
        .welcome-text { 
            color: #34495e; 
            font-weight: 600;
        }
        .content { 
            background: white; 
            padding: 30px; 
            border-radius: 12px; 
            box-shadow: 0 6px 15px rgba(0,0,0,0.1); 
            min-height: 70vh;
        }
        .card-welcome {
            border: 2px dashed #bdc3c7;
            padding: 40px;
            text-align: center;
            background: #fdfdfd;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <div class="sidebar">
            <div class="sidebar-header">
                <h2>Menu Utama</h2>
            </div>
            <ul class="sidebar-menu list-unstyled">
                <li>
                    <a href="{{ route('kasir.dashboard') }}">
                        <i class="fa fa-tachometer-alt fa-fw me-2"></i> Dashboard
                    </a>
                </li>
                <li>
                    <!-- Rute ke halaman POS (Point of Sale) yang sebenarnya -->
                    <a href="{{ route('kasir.bayar') }}">
                        <i class="fa fa-cash-register fa-fw me-2"></i> Transaksi Baru
                    </a>
                </li>
                {{-- <li>
                    <a href="{{ route('kasir') }}">
                        <i class="fa fa-receipt fa-fw me-2"></i> Riwayat Transaksi
                    </a>
                </li> --}}
                <li>
                    <a href="{{ url('/katalog') }}">
                        <i class="fa fa-book-open fa-fw me-2"></i> Katalog Buku
                    </a>
                </li>
                <li>
                    <a href="{{ url('keranjang') }}">
                        <i class="fa fa-book-open fa-fw me-2"></i> Keranjang
                    </a>
                </li>
                {{-- Anda bisa tambahkan link lain di sini jika diperlukan --}}
            </ul>
        </div>

        <!-- Main Content -->
        <div class="main-content">
            <div class="header">
                <h1 class="welcome-text">Selamat Datang Kasir</h1>
                <div class="user-profile">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-danger rounded-pill shadow-sm">
                            <i class="fa fa-sign-out-alt me-1"></i> Logout
                        </button>
                    </form>
                </div>
            </div>
                @yield('content')
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
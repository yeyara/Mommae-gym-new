<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Mommae Gym') }} - Admin | @yield('title')</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=poppins:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(180deg, rgb(46, 32, 168) 52%, #1286FF 100%);
            min-height: 100vh;
            display: flex;
        }

        /* SIDEBAR KIRI - SAMA DENGAN KASIR */
        .sidebar {
            width: 280px;
            background: linear-gradient(180deg, rgb(46, 32, 168) 52%, #1286FF 100%);
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            overflow-y: auto;
            box-shadow: 4px 0 15px rgba(0, 0, 0, 0.1);
        }

        .sidebar-header {
            padding: 30px 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-logo {
            width: 80px;
            height: 80px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }

        .sidebar-logo img {
            width: 50px;
            height: 50px;
            object-fit: contain;
        }

        .sidebar-header h3 {
            font-size: 20px;
            font-weight: 600;
        }

        .sidebar-header p {
            font-size: 14px;
            opacity: 0.8;
            margin-top: 5px;
        }

        .sidebar-menu {
            flex: 1;
            padding: 20px 0;
        }

        .menu-item {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            margin: 5px 10px;
            border-radius: 10px;
        }

        .menu-item i {
            font-size: 20px;
            margin-right: 15px;
            width: 25px;
        }

        .menu-item span {
            font-size: 15px;
            font-weight: 500;
        }

        .menu-item:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .menu-item.active {
            background: white;
            color: rgb(46, 32, 168);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.2);
        }

        .menu-item.active i {
            color: rgb(46, 32, 168);
        }

        .sidebar-footer {
            padding: 20px;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-info {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-weight: 600;
        }

        .user-details {
            flex: 1;
        }

        .user-name {
            font-weight: 600;
            font-size: 14px;
        }

        .user-role {
            font-size: 12px;
            opacity: 0.7;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 10px;
            border-radius: 8px;
            transition: all 0.3s;
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
        }

        .logout-btn:hover {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .logout-btn i {
            margin-right: 10px;
        }

        /* MAIN CONTENT (PUTIH) */
        .main-content {
            flex: 1;
            margin-left: 280px;
            background: #f5f5f5;
            min-height: 100vh;
        }

        .content-header {
            background: white;
            padding: 20px 30px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .content-header h1 {
            font-size: 24px;
            color: #333;
            font-weight: 600;
        }

        .content-body {
            padding: 30px;
            background: white;
            margin: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            min-height: calc(100vh - 180px);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>
    <!-- SIDEBAR KIRI (BIRU) -->
    <div class="sidebar">
        <div class="sidebar-header">
            <div class="sidebar-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo">
            </div>
            <h3>MOMMAEGYM</h3>
            <p>Admin Panel</p>
        </div>

        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="menu-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                <i class="bi bi-house-door"></i>
                <span>Home</span>
            </a>
            <a href="{{ route('admin.membership.paket') }}" class="menu-item {{ request()->routeIs('admin.membership*') ? 'active' : '' }}">
                <i class="bi bi-person-plus"></i>
                <span>Kelola Membership</span>
            </a>
            <a href="{{ route('admin.produk.index') }}" class="menu-item {{ request()->routeIs('admin.produk*') ? 'active' : '' }}">
                <i class="bi bi-cart"></i>
                <span>Kelola Produk</span>
            </a>
            <a href="{{ route('admin.transaksi') }}" class="menu-item {{ request()->routeIs('admin.transaksi*') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Kelola Transaksi</span>
            </a>
            <a href="{{ route('admin.user.index') }}" class="menu-item {{ request()->routeIs('admin.user*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Kelola User</span>
            </a>
        </div>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div class="user-details">
                    <div class="user-name">{{ Auth::user()->name }}</div>
                    <div class="user-role">Admin</div>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    <i class="bi bi-box-arrow-right"></i>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MAIN CONTENT (PUTIH) -->
    <div class="main-content">
        <div class="content-header">
            <h1>@yield('title')</h1>
            <div>{{ date('d M Y') }}</div>
        </div>

        <div class="content-body">
            @yield('content')
        </div>
    </div>

    @yield('scripts')
</body>
</html>
@extends('layouts.owner')

@section('title', 'Dashboard Owner')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Dashboard Owner</h1>
        <p class="text-gray-600 mt-1">Selamat datang, {{ Auth::user()->name }}!</p>
    </div>
    <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
        <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<!-- Statistik Cards -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
    
    <!-- Card Total Pendapatan -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">TOTAL PENDAPATAN</p>
                <h3 style="color: #0f172a; font-size: 32px; font-weight: 700;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                <div style="margin-top: 12px;">
                    <p style="color: #10b981; font-size: 12px;">Membership: Rp {{ number_format($totalPendapatanMembership, 0, ',', '.') }}</p>
                    <p style="color: #f59e0b; font-size: 12px;">Produk: Rp {{ number_format($totalPendapatanProduk, 0, ',', '.') }}</p>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #059669); border-radius: 18px; padding: 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card Total Member -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">TOTAL MEMBER</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700;">{{ $totalMember }}</h3>
                <div style="margin-top: 12px;">
                    <p style="color: #10b981; font-size: 12px;">🟢 Aktif: {{ $memberAktif }}</p>
                    <p style="color: #ef4444; font-size: 12px;">🔴 Expired: {{ $memberExpired }}</p>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 18px; padding: 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <div style="margin-top: 12px;">
            <div style="height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden;">
                <div style="width: {{ ($memberAktif / max($totalMember, 1)) * 100 }}%; height: 100%; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
            </div>
        </div>
    </div>

    <!-- Card Total Transaksi -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">TOTAL TRANSAKSI</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700;">{{ $totalTransaksi }}</h3>
                <div style="margin-top: 12px;">
                    <p style="color: #3b82f6; font-size: 12px;">Membership: {{ $totalTransaksiMembership }}</p>
                    <p style="color: #f59e0b; font-size: 12px;">Produk: {{ $totalTransaksiProduk }}</p>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 18px; padding: 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
    </div>

    <!-- Card Check-in Hari Ini -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">CHECK-IN HARI INI</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700;">{{ $totalCheckinHariIni }}</h3>
                <p style="color: #64748b; font-size: 12px; margin-top: 12px;">Total kedatangan member</p>
            </div>
            <div style="background: linear-gradient(135deg, #8b5cf6, #7c3aed); border-radius: 18px; padding: 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-top: 30px;">
    <a href="{{ route('owner.laporan.penjualan') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;" 
       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)'"
       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
        <div style="background-color: #dbeafe; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Laporan Penjualan</span>
    </a>
    
    <a href="{{ route('owner.laporan.member') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;"
       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)'"
       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
        <div style="background-color: #dcfce7; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Laporan Member</span>
    </a>
    
    <a href="{{ route('owner.laporan.checkin') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;"
       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)'"
       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
        <div style="background-color: #fef9c3; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Laporan Check-in</span>
    </a>
    
    <a href="{{ route('owner.laporan.user') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;"
       onmouseover="this.style.transform='translateY(-3px)'; this.style.boxShadow='0 10px 20px rgba(0,0,0,0.1)'"
       onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='none'">
        <div style="background-color: #ede9fe; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#8b5cf6" stroke-width="2">
                <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Log Aktivitas</span>
    </a>
</div>
@endsection
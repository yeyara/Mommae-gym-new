@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <!-- Header dengan welcome message dan tanggal -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Admin</h1>
            <p class="text-gray-600 mt-1">Selamat datang kembali, {{ Auth::user()->name }}!</p>
        </div>
        <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
            <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

    <!-- Statistik Cards - Sama persis dengan kasir -->
    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
        
        <!-- Card 1: Total Member -->
        <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">TOTAL MEMBER</p>
                    <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0; line-height: 1.2;">{{ $totalMember }}</h3>
                    <div style="display: flex; align-items: center; margin-top: 12px;">
                        <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                        <p style="color: #64748b; font-size: 14px; margin: 0;">Aktif: {{ $memberAktif }} | Nonaktif: {{ $memberNonaktif }}</p>
                    </div>
                </div>
                <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                        <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
            </div>
            <!-- Grafik sederhana -->
            <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: {{ ($memberAktif / max($totalMember, 1)) * 100 }}%; height: 100%; background: linear-gradient(90deg, #3b82f6, #2563eb); border-radius: 2px;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 8px;">
                <span style="color: #94a3b8; font-size: 12px;">Total: {{ $totalMember }}</span>
                <span style="color: #3b82f6; font-size: 12px; font-weight: 600;">{{ round(($memberAktif / max($totalMember, 1)) * 100) }}% Aktif</span>
            </div>
        </div>

        <!-- Card 2: Total Transaksi -->
        <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">TOTAL TRANSAKSI</p>
                    <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0; line-height: 1.2;">{{ $totalTransaksi }}</h3>
                    <div style="display: flex; align-items: center; margin-top: 12px;">
                        <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                        <p style="color: #64748b; font-size: 14px; margin: 0;">Semua transaksi</p>
                    </div>
                </div>
                <div style="background: linear-gradient(135deg, #22c55e, #16a34a); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(22, 163, 74, 0.3);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                        <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
            </div>
            <!-- Grafik sederhana -->
            <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: 100%; height: 100%; background: linear-gradient(90deg, #22c55e, #16a34a); border-radius: 2px;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 8px;">
                <span style="color: #94a3b8; font-size: 12px;">Total</span>
                <span style="color: #22c55e; font-size: 12px; font-weight: 600;">{{ $totalTransaksi }} Transaksi</span>
            </div>
        </div>

        <!-- Card 3: Total Pendapatan -->
        <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">TOTAL PENDAPATAN</p>
                    <h3 style="color: #0f172a; font-size: 32px; font-weight: 700; margin: 0; line-height: 1.2;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</h3>
                    <div style="display: flex; align-items: center; margin-top: 12px;">
                        <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                        <p style="color: #64748b; font-size: 14px; margin: 0;">Dari semua transaksi</p>
                    </div>
                </div>
                <div style="background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(217, 119, 6, 0.3);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                        <path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
            </div>
            <!-- Grafik sederhana -->
            <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: 100%; height: 100%; background: linear-gradient(90deg, #f59e0b, #d97706); border-radius: 2px;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 8px;">
                <span style="color: #94a3b8; font-size: 12px;">Total Pendapatan</span>
                <span style="color: #f59e0b; font-size: 12px; font-weight: 600;">Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            </div>
        </div>

        <!-- Card 4: Total User -->
        <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
            <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                <div>
                    <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">TOTAL USER</p>
                    <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0; line-height: 1.2;">{{ $totalUser }}</h3>
                    <div style="display: flex; align-items: center; margin-top: 12px;">
                        <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                        <p style="color: #64748b; font-size: 14px; margin: 0;">Aktif: {{ $userAktif }}</p>
                    </div>
                </div>
                <div style="background: linear-gradient(135deg, #a855f7, #9333ea); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(147, 51, 234, 0.3);">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                        <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>
            <!-- Grafik sederhana -->
            <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: {{ ($userAktif / max($totalUser, 1)) * 100 }}%; height: 100%; background: linear-gradient(90deg, #a855f7, #9333ea); border-radius: 2px;"></div>
            </div>
            <div style="display: flex; justify-content: space-between; margin-top: 8px;">
                <span style="color: #94a3b8; font-size: 12px;">Total: {{ $totalUser }}</span>
                <span style="color: #a855f7; font-size: 12px; font-weight: 600;">{{ round(($userAktif / max($totalUser, 1)) * 100) }}% Aktif</span>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-top: 30px;">
        <a href="{{ route('admin.membership.paket') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none;">
            <div style="background-color: #dbeafe; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2"><path d="M20 7h-4.18A3 3 0 0016 5.18V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v1.18A3 3 0 008.18 7H4a2 2 0 00-2 2v10a2 2 0 002 2h16a2 2 0 002-2V9a2 2 0 00-2-2z"/></svg>
            </div>
            <span style="color: #374151; font-size: 14px;">Kelola Paket</span>
        </a>
        <a href="{{ route('admin.membership.member') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none;">
            <div style="background-color: #dcfce7; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2"><path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <span style="color: #374151; font-size: 14px;">Kelola Member</span>
        </a>
        <a href="{{ route('admin.produk.index') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none;">
            <div style="background-color: #fef9c3; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2"><path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/></svg>
            </div>
            <span style="color: #374151; font-size: 14px;">Kelola Produk</span>
        </a>
    </div>

    <style>
        @media (min-width: 768px) {
            div[style*="grid-template-columns: repeat(2, 1fr)"] {
                grid-template-columns: repeat(4, 1fr);
            }
        }
    </style>
@endsection
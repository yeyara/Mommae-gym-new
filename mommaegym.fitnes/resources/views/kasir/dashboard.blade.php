@extends('layouts.kasir')

@section('title', 'Dashboard Kasir')

@section('content')
    <!-- Header dengan welcome message dan tanggal -->
    <div class="flex justify-between items-center mb-8">
        <div>
            <h1 class="text-3xl font-bold text-gray-800">Dashboard Kasir</h1>
            <p class="text-gray-600 mt-1">Selamat datang kembali, {{ Auth::user()->name }}!</p>
        </div>
        <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
            <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
        </div>
    </div>

   <!-- Statistik Cards - Lebih Elegan & Rapi -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px;">
    
    <!-- Card 1: Total Pengunjung -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">TOTAL PENGUNJUNG</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0; line-height: 1.2;">{{ $totalPengunjungHariIni }}</h3>
                <div style="display: flex; align-items: center; margin-top: 12px;">
                    <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                    <p style="color: #64748b; font-size: 14px; margin: 0;">Hari ini</p>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #3b82f6, #2563eb); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
        </div>
        <!-- Grafik sederhana -->
        <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
            <div style="width: 75%; height: 100%; background: linear-gradient(90deg, #3b82f6, #2563eb); border-radius: 2px;"></div>
        </div>
        <div style="display: flex; justify-content: space-between; margin-top: 8px;">
            <span style="color: #94a3b8; font-size: 12px;">Target: 100</span>
            <span style="color: #3b82f6; font-size: 12px; font-weight: 600;">75%</span>
        </div>
    </div>

    <!-- Card 2: Membership Baru -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">MEMBERSHIP BARU</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0; line-height: 1.2;">{{ $membershipBaruHariIni }}</h3>
                <div style="display: flex; align-items: center; margin-top: 12px;">
                    <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                    <p style="color: #64748b; font-size: 14px; margin: 0;">Hari ini</p>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #22c55e, #16a34a); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(22, 163, 74, 0.3);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
                </svg>
            </div>
        </div>
        <!-- Grafik sederhana -->
        <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
            <div style="width: 45%; height: 100%; background: linear-gradient(90deg, #22c55e, #16a34a); border-radius: 2px;"></div>
        </div>
        <div style="display: flex; justify-content: space-between; margin-top: 8px;">
            <span style="color: #94a3b8; font-size: 12px;">Target: 20</span>
            <span style="color: #22c55e; font-size: 12px; font-weight: 600;">45%</span>
        </div>
    </div>

    <!-- Card 4: Check-in -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.02); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">CHECK-IN HARI INI</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0; line-height: 1.2;">{{ $checkinHariIni }}</h3>
                <div style="display: flex; align-items: center; margin-top: 12px;">
                    <span style="background-color: #22c55e; width: 8px; height: 8px; border-radius: 50%; display: inline-block; margin-right: 8px;"></span>
                    <p style="color: #64748b; font-size: 14px; margin: 0;">Total kedatangan</p>
                </div>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 18px; padding: 16px; box-shadow: 0 10px 15px -3px rgba(217, 119, 6, 0.3);">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <!-- Grafik sederhana -->
        <div style="margin-top: 20px; height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
            <div style="width: 60%; height: 100%; background: linear-gradient(90deg, #f59e0b, #d97706); border-radius: 2px;"></div>
        </div>
        <div style="display: flex; justify-content: space-between; margin-top: 8px;">
            <span style="color: #94a3b8; font-size: 12px;">Kapasitas: 50</span>
            <span style="color: #f59e0b; font-size: 12px; font-weight: 600;">60%</span>
        </div>
    </div>
</div>

    <!-- Aktivitas Terbaru dengan style konsisten -->
    <div style="background-color: white; border-radius: 16px; border: 1px solid #e5e7eb; overflow: hidden; margin-bottom: 30px;">
        <!-- Header -->
        <div style="background: linear-gradient(to right, #f9fafb, #f3f4f6); padding: 16px 24px; border-bottom: 1px solid #e5e7eb;">
            <h3 style="font-size: 18px; font-weight: 600; color: #1f2937; margin: 0;">Aktivitas Terbaru</h3>
        </div>
        
        <!-- Table -->
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse;">
                <thead style="background-color: #f9fafb;">
                    <tr>
                        <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase;">Waktu</th>
                        <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase;">Member</th>
                        <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase;">Aktivitas</th>
                        <th style="padding: 12px 24px; text-align: left; font-size: 12px; font-weight: 500; color: #6b7280; text-transform: uppercase;">Status</th>
                    </tr>
                </thead>
                <tbody style="background-color: white;">
                    @php
                        $aktivitas = collect();
                        
                        $checkins = App\Models\Checkin::latest()->take(5)->get()->map(function($item) {
                            return [
                                'waktu' => $item->tgl_masuk,
                                'member' => $item->nama_member,
                                'aktivitas' => 'Check-in',
                                'status' => $item->status_member
                            ];
                        });
                        
                        $transaksis = App\Models\Transaksi::with('member', 'paket')
                                    ->latest()
                                    ->take(5)
                                    ->get()
                                    ->map(function($item) {
                                        return [
                                            'waktu' => $item->created_at,
                                            'member' => $item->member->nama_member ?? '-',
                                            'aktivitas' => 'Transaksi ' . ($item->paket->nama_paket ?? 'Membership'),
                                            'status' => $item->status_member
                                        ];
                                    });
                        
                        $aktivitas = $checkins->concat($transaksis)->sortByDesc('waktu')->take(5);
                    @endphp

                    @forelse($aktivitas as $aktif)
                        <tr style="border-top: 1px solid #e5e7eb;">
                            <td style="padding: 16px 24px; font-size: 14px; color: #4b5563;">
                                {{ \Carbon\Carbon::parse($aktif['waktu'])->diffForHumans() }}
                            </td>
                            <td style="padding: 16px 24px; font-size: 14px; font-weight: 500; color: #111827;">
                                {{ $aktif['member'] }}
                            </td>
                            <td style="padding: 16px 24px; font-size: 14px; color: #4b5563;">
                                {{ $aktif['aktivitas'] }}
                            </td>
                            <td style="padding: 16px 24px;">
                                @if($aktif['status'] == 'aktif')
                                    <span style="background-color: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500; border: 1px solid #a7f3d0;">
                                        Aktif
                                    </span>
                                @else
                                    <span style="background-color: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 9999px; font-size: 12px; font-weight: 500; border: 1px solid #fecaca;">
                                        Expired
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="padding: 48px 24px; text-align: center; color: #6b7280;">
                                <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#9ca3af" stroke-width="2" style="margin: 0 auto 12px;">
                                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p style="font-size: 16px; margin: 0;">Belum ada aktivitas hari ini</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Footer -->
        <div style="background-color: #f9fafb; padding: 16px 24px; border-top: 1px solid #e5e7eb;">
            <a href="{{ route('kasir.aktivitas') }}" style="color: #2563eb; font-size: 14px; font-weight: 500; text-decoration: none; display: flex; align-items: center;">
                Lihat semua aktivitas
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="margin-left: 4px;">
                    <path d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>

    <!-- Quick Actions dengan style konsisten -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-top: 30px;">
    <!-- Membership Baru -->
    <a href="{{ route('kasir.membership.paket') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;">
        <div style="background-color: #dbeafe; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#2563eb" stroke-width="2">
                <path d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Membership Baru</span>
    </a>

    <!-- Registrasi Produk -->
    <a href="{{ route('kasir.produk') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;">
        <div style="background-color: #dcfce7; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#16a34a" stroke-width="2">
                <path d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Registrasi Produk</span>
    </a>

    <!-- Check-in -->
    <a href="{{ route('kasir.checkin') }}" style="background-color: white; border-radius: 12px; border: 1px solid #e5e7eb; padding: 16px; text-align: center; text-decoration: none; transition: all 0.3s;">
        <div style="background-color: #fef9c3; width: 48px; height: 48px; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin: 0 auto 12px;">
            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#ca8a04" stroke-width="2">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>
        <span style="color: #374151; font-size: 14px; font-weight: 500;">Check-in</span>
    </a>
</div>

    <!-- Responsive untuk layar besar -->
    <style>
        @media (min-width: 768px) {
            .grid-cols-1.md\:grid-cols-2 {
                grid-template-columns: repeat(2, 1fr);
            }
            div[style*="grid-template-columns: repeat(2, 1fr)"] {
                grid-template-columns: repeat(4, 1fr);
            }
        }
    </style>
@endsection
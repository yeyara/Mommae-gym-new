@extends('layouts.owner')

@section('title', 'Laporan User')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Laporan User</h1>
    </div>
    <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
        <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<!-- Filter & Export -->
<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; align-items: flex-end;">
    <!-- Filter Tanggal -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
            <path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
        </svg>
        <input type="date" id="filterTanggal" class="border-none focus:outline-none text-sm py-1 bg-transparent" style="width: 130px;" value="{{ $tanggal ?? '' }}">
    </div>
    
    <!-- Filter Role -->
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
            <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
        </svg>
        <select id="filterRole" class="border-none focus:outline-none text-sm py-1 bg-transparent">
            <option value="">Semua Role</option>
            <option value="kasir" {{ ($role ?? '') == 'kasir' ? 'selected' : '' }}>Kasir</option>
            <option value="admin" {{ ($role ?? '') == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="owner" {{ ($role ?? '') == 'owner' ? 'selected' : '' }}>Owner</option>
        </select>
    </div>
    
    <!-- Tombol Filter -->
    <button onclick="filterData()" 
            style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 6h18M6 12h12M10 18h4"/>
        </svg>
        Filter
    </button>
    
    <!-- Tombol Export -->
    <button onclick="exportData()" 
            style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 3v12m0 0l-3-3m3 3l3-3M5 21h14"/>
        </svg>
        Export Excel/PDF
    </button>
</div>

<!-- Card Statistik Riwayat Kasir dan Admin -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
    
    <!-- Card Total Kasir -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">Total Kasir</p>
                <h3 style="color: #0f172a; font-size: 36px; font-weight: 700;">{{ $totalKasir ?? 0 }}</h3>
            </div>
            <div style="background: #dbeafe; border-radius: 16px; padding: 12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="2">
                    <path d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
        </div>
        <div style="margin-top: 16px; display: flex; gap: 12px;">
            <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                🟢 Aktif: {{ $kasirAktif ?? 0 }}
            </span>
            <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                🔴 Nonaktif: {{ $kasirNonaktif ?? 0 }}
            </span>
        </div>
        <!-- Grafik sederhana -->
        <div style="margin-top: 12px;">
            <div style="height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: {{ (($kasirAktif ?? 0) / max(($totalKasir ?? 1), 1)) * 100 }}%; height: 100%; background: linear-gradient(90deg, #3b82f6, #2563eb);"></div>
            </div>
        </div>
    </div>
    
    <!-- Card Total Admin -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">Total Admin</p>
                <h3 style="color: #0f172a; font-size: 36px; font-weight: 700;">{{ $totalAdmin ?? 0 }}</h3>
            </div>
            <div style="background: #dcfce7; border-radius: 16px; padding: 12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2">
                    <path d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
        </div>
        <div style="margin-top: 16px; display: flex; gap: 12px;">
            <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                🟢 Aktif: {{ $adminAktif ?? 0 }}
            </span>
            <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px; font-size: 12px;">
                🔴 Nonaktif: {{ $adminNonaktif ?? 0 }}
            </span>
        </div>
        <!-- Grafik sederhana -->
        <div style="margin-top: 12px;">
            <div style="height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: {{ (($adminAktif ?? 0) / max(($totalAdmin ?? 1), 1)) * 100 }}%; height: 100%; background: linear-gradient(90deg, #22c55e, #16a34a);"></div>
            </div>
        </div>
    </div>
    
    <!-- Card Total Aktivitas -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: center;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500;">Total Aktivitas</p>
                <h3 style="color: #0f172a; font-size: 36px; font-weight: 700;">{{ $totalLogs ?? 0 }}</h3>
            </div>
            <div style="background: #fef9c3; border-radius: 16px; padding: 12px;">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#eab308" stroke-width="2">
                    <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
            </div>
        </div>
        <div style="margin-top: 16px;">
            <p style="color: #64748b; font-size: 13px;">Aktivitas terbanyak: <strong>{{ $aktivitasTerbanyak->first()->aktivitas ?? '-' }}</strong></p>
            @if($aktivitasTerbanyak->first())
            <p style="color: #f59e0b; font-size: 12px; margin-top: 4px;">{{ $aktivitasTerbanyak->first()->total }} kali terjadi</p>
            @endif
        </div>
        <!-- Grafik sederhana -->
        <div style="margin-top: 12px;">
            <div style="height: 4px; background-color: #e2e8f0; border-radius: 2px; overflow: hidden;">
                <div style="width: 100%; height: 100%; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Log Aktivitas -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Log Aktivitas (Kasir & Admin)</h2>
    
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Waktu</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">User</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Role</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Aktivitas</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">Keterangan</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569;">IP Address</th>
                  
            </thead>
            <tbody>
                @forelse($logs as $index => $log)
                <tr style="border-bottom: 1px solid #f1f5f9; transition: background 0.2s;" 
                    onmouseover="this.style.backgroundColor='#fafbff'" 
                    onmouseout="this.style.backgroundColor='transparent'">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-size: 14px; color: #4b5563;">{{ \Carbon\Carbon::parse($log->created_at)->format('d/m/Y H:i:s') }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a;">{{ $log->nama_user }}</td>
                    <td style="padding: 16px 16px;">
                        @php
                            $roleColor = match($log->role) {
                                'admin' => 'bg-blue-100 text-blue-800',
                                'owner' => 'bg-purple-100 text-purple-800',
                                default => 'bg-green-100 text-green-800'
                            };
                        @endphp
                        <span class="px-2 py-1 rounded-full text-xs {{ $roleColor }}">
                            {{ ucfirst($log->role) }}
                        </span>
                    </td>
                    <td style="padding: 16px 16px; font-size: 14px; color: #4b5563;">
                        {{ str_replace('_', ' ', ucfirst($log->aktivitas)) }}
                    </td>
                    <td style="padding: 16px 16px; font-size: 14px; color: #4b5563;">
                        {{ \Illuminate\Support\Str::limit($log->keterangan, 50) }}
                    </td>
                    <td style="padding: 16px 16px; font-size: 14px; color: #4b5563;">
                        {{ $log->ip_address }}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 60px; text-align: center; color: #94a3b8;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin: 0 auto 12px;">
                            <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p>Belum ada log aktivitas</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if($logs->count() > 0)
    <div style="margin-top: 16px; padding: 12px; background: #f8fafc; border-radius: 12px;">
        <p style="font-size: 12px; color: #64748b;">
            Menampilkan {{ $logs->count() }} log aktivitas
            @if($tanggal) - Tanggal: {{ \Carbon\Carbon::parse($tanggal)->format('d/m/Y') }} @endif
            @if($role) - Role: {{ ucfirst($role) }} @endif
        </p>
    </div>
    @endif
</div>

<script>
    function filterData() {
        let tanggal = document.getElementById('filterTanggal').value;
        let role = document.getElementById('filterRole').value;
        let url = new URL(window.location.href);
        
        if (tanggal) url.searchParams.set('tanggal', tanggal);
        else url.searchParams.delete('tanggal');
        
        if (role) url.searchParams.set('role', role);
        else url.searchParams.delete('role');
        
        window.location.href = url.toString();
    }
    
    function exportData() {
        let tanggal = document.getElementById('filterTanggal').value;
        let role = document.getElementById('filterRole').value;
        
        let url = '{{ route("owner.laporan.user.export") }}';
        let params = [];
        
        if (tanggal) params.push('tanggal=' + tanggal);
        if (role) params.push('role=' + role);
        
        if (params.length > 0) url += '?' + params.join('&');
        
        window.location.href = url;
    }
</script>
@endsection
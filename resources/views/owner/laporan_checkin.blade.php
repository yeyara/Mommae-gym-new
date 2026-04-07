@extends('layouts.owner')

@section('title', 'Laporan Check-in')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Laporan Check-in</h1>
        <p class="text-gray-600 mt-1">Statistik kedatangan member</p>
    </div>
    <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
        <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<!-- Filter & Export -->
<div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 24px; align-items: flex-end;">
    <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
            <path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
        </svg>
        <input type="date" id="filterTanggal" class="border-none focus:outline-none text-sm py-1 bg-transparent" style="width: 130px;" value="{{ $tanggal ?? '' }}">
    </div>
    
    <button onclick="filterData()" 
            style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M3 6h18M6 12h12M10 18h4"/>
        </svg>
        Filter
    </button>
    
    <div style="display: flex; gap: 10px;">
    <form method="POST" action="{{ route('owner.laporan.checkin.export.excel') }}" style="display: inline;">
        @csrf
        <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
        <button type="submit" 
                style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M12 3v12m0 0l-3-3m3 3l3-3M5 21h14"/>
            </svg>
            Export Excel
        </button>
    </form>
    
    <form method="POST" action="{{ route('owner.laporan.checkin.export.pdf') }}" style="display: inline;">
        @csrf
        <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
        <button type="submit" 
                style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer; display: flex; align-items: center; gap: 6px; font-weight: 500;">
            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <path d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M7 10l5 5 5-5M12 3v12"/>
            </svg>
            Export PDF
        </button>
    </form>
</div>

<!-- 2 Statistik Cards -->
<div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; width: 100%;">
    
    <!-- Card Jam Sibuk -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">JAM SIBUK</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0;">{{ $jamSibukLabel }}</h3>
                <p style="color: #64748b; font-size: 14px; margin-top: 12px;">{{ $jamSibukTotal }} kunjungan</p>
            </div>
            <div style="background: linear-gradient(135deg, #f59e0b, #d97706); border-radius: 18px; padding: 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div style="margin-top: 16px;">
            <div style="height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden;">
                <div style="width: {{ min(($jamSibukTotal / 50) * 100, 100) }}%; height: 100%; background: linear-gradient(90deg, #f59e0b, #d97706);"></div>
            </div>
        </div>
    </div>
    
    <!-- Card Total Kunjungan Hari Ini -->
    <div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
        <div style="display: flex; justify-content: space-between; align-items: flex-start;">
            <div>
                <p style="color: #64748b; font-size: 14px; font-weight: 500; letter-spacing: 0.5px; margin: 0 0 8px 0;">TOTAL KUNJUNGAN</p>
                <h3 style="color: #0f172a; font-size: 42px; font-weight: 700; margin: 0;">{{ $totalKunjunganHariIni }}</h3>
                <p style="color: #64748b; font-size: 14px; margin-top: 12px;">Kunjungan hari ini</p>
            </div>
            <div style="background: linear-gradient(135deg, #10b981, #059669); border-radius: 18px; padding: 16px;">
                <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="1.8">
                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
        </div>
        <div style="margin-top: 16px;">
            <div style="height: 6px; background: #e2e8f0; border-radius: 3px; overflow: hidden;">
                <div style="width: {{ min(($totalKunjunganHariIni / 50) * 100, 100) }}%; height: 100%; background: linear-gradient(90deg, #10b981, #059669);"></div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Member Paling Sering Datang -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">🏆 Member Paling Sering Datang</h2>
    
    <div class="overflow-x-auto" style="width: 100%; margin: 0; padding: 0;">
        <table style="width: 100%; border-collapse: collapse; table-layout: auto;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">No</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Nama Member</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">No HP</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Total Kunjungan</th>
                    <th style="padding: 16px 16px; text-align: left; font-size: 13px; font-weight: 600; color: #475569; white-space: nowrap;">Kunjungan Terakhir</th>
                   ·
            </thead>
            <tbody>
                @forelse($memberTeratas as $index => $member)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 16px 16px; font-size: 14px; color: #334155; white-space: nowrap;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-weight: 500; color: #0f172a; white-space: nowrap;">{{ $member['nama_member'] }}</td>
                    <td style="padding: 16px 16px; color: #475569; white-space: nowrap;">{{ $member['no_hp'] }}</td>
                    <td style="padding: 16px 16px; white-space: nowrap;">
                        <span style="background: #dbeafe; color: #2563eb; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 500;">
                            {{ $member['total_kunjungan'] }}x
                        </span>
                    </td>
                    <td style="padding: 16px 16px; color: #475569; white-space: nowrap;">{{ $member['terakhir'] }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" style="padding: 60px; text-align: center; color: #94a3b8;">
                        <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="#cbd5e1" stroke-width="1.5" style="margin: 0 auto 12px;">
                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p>Belum ada data check-in</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    
    @if(count($memberTeratas) > 0)
    <div style="margin-top: 16px; padding: 12px; background: #f8fafc; border-radius: 12px;">
        <p style="font-size: 12px; color: #64748b;">Menampilkan {{ count($memberTeratas) }} member dengan kunjungan terbanyak</p>
    </div>
    @endif
</div>

<script>
    function filterData() {
        let tanggal = document.getElementById('filterTanggal').value;
        let url = new URL(window.location.href);
        
        if (tanggal) url.searchParams.set('tanggal', tanggal);
        else url.searchParams.delete('tanggal');
        
        window.location.href = url.toString();
    }
    
    function exportData() {
        alert('Export Excel/PDF akan segera hadir');
    }
</script>
@endsection
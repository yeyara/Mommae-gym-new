@extends('layouts.owner')

@section('title', 'Laporan Member')

@section('content')
<div class="flex justify-between items-center mb-8">
    <div>
        <h1 class="text-3xl font-bold text-gray-800">Laporan Member</h1>
    </div>
    <div class="bg-white px-6 py-3 rounded-lg shadow-sm">
        <p class="text-gray-600 font-medium">{{ now()->format('l, d F Y') }}</p>
    </div>
</div>

<!-- Daftar Member -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0; margin-bottom: 30px;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Daftar Member</h2>
    
    <!-- Filter Status -->
    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; align-items: flex-end;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
                <path d="M3 6h18M6 12h12M10 18h4"/>
            </svg>
            <select id="filterStatus" class="border-none focus:outline-none text-sm py-1 bg-transparent">
                <option value="">Semua Member</option>
                <option value="aktif">Aktif</option>
                <option value="expired">Expired</option>
            </select>
        </div>
        
        <button onclick="filterMember()" 
                style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer;">
            Filter
        </button>
    </div>
    
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px;">No</th>
                    <th style="padding: 16px 16px;">Nama Member</th>
                    <th style="padding: 16px 16px;">No HP</th>
                    <th style="padding: 16px 16px;">Paket Terakhir</th>
                    <th style="padding: 16px 16px;">Masa Aktif</th>
                    <th style="padding: 16px 16px;">Status</th>
                   ·
            </thead>
            <tbody id="memberTable">
                @foreach($semuaMember as $index => $member)
                <tr style="border-bottom: 1px solid #e5e7eb;">
                    <td style="padding: 16px 16px;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px; font-weight: 500;">{{ $member['nama_member'] }}</td>
                    <td style="padding: 16px 16px;">{{ $member['no_hp'] }}</td>
                    <td style="padding: 16px 16px;">{{ $member['paket'] }}</td>
                    <td style="padding: 16px 16px;">{{ $member['expired'] }}</td>
                    <td style="padding: 16px 16px;">
                        @if($member['status'] == 'Aktif')
                            <span style="background: #d1fae5; color: #065f46; padding: 4px 12px; border-radius: 20px;">🟢 Aktif</span>
                        @else
                            <span style="background: #fee2e2; color: #991b1b; padding: 4px 12px; border-radius: 20px;">🔴 Expired</span>
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Transaksi Membership -->
<div style="background: white; border-radius: 20px; padding: 24px; box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1); border: 1px solid #f0f0f0;">
    <h2 class="text-xl font-bold text-gray-800 mb-4">Transaksi Membership</h2>
    
    <!-- Filter & Export -->
    <div style="display: flex; flex-wrap: wrap; gap: 12px; margin-bottom: 20px; align-items: flex-end;">
        <div style="background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 10px; padding: 8px 14px; display: flex; align-items: center; gap: 8px;">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#3b82f6" stroke-width="1.8">
                <path d="M8 2v4m8-4v4M3 10h18M5 4h14a2 2 0 012 2v14a2 2 0 01-2 2H5a2 2 0 01-2-2V6a2 2 0 012-2z"/>
            </svg>
            <input type="date" id="filterTanggalTransaksi" class="border-none focus:outline-none text-sm py-1 bg-transparent" style="width: 130px;">
        </div>
        
        <button onclick="filterTransaksi()" 
                style="background: linear-gradient(135deg, #3b82f6, #2563eb); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer;">
            Filter
        </button>
        
        <!-- TOMBOL EXPORT EXCEL & PDF -->
        <div style="display: flex; gap: 10px;">
            <form method="POST" action="{{ route('owner.laporan.member.export.excel') }}" style="display: inline;">
                @csrf
                <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
                <button type="submit" 
                        style="background: linear-gradient(135deg, #10b981, #059669); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer;">
                    Export Excel
                </button>
            </form>
            
            <form method="POST" action="{{ route('owner.laporan.member.export.pdf') }}" style="display: inline;">
                @csrf
                <input type="hidden" name="tanggal" value="{{ request('tanggal') }}">
                <button type="submit" 
                        style="background: linear-gradient(135deg, #ef4444, #dc2626); color: white; border: none; border-radius: 10px; padding: 8px 18px; cursor: pointer;">
                    Export PDF
                </button>
            </form>
        </div>
    </div>
    
    <div class="overflow-x-auto">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8fafc; border-bottom: 2px solid #e5e7eb;">
                    <th style="padding: 16px 16px;">No</th>
                    <th style="padding: 16px 16px;">Waktu</th>
                    <th style="padding: 16px 16px;">Member</th>
                    <th style="padding: 16px 16px;">Paket</th>
                    <th style="padding: 16px 16px;">Total</th>
                    <th style="padding: 16px 16px;">Kasir</th>
                    <th style="padding: 16px 16px;">Aksi</th>
                   ·
            </thead>
            <tbody id="transaksiTable">
                @foreach($transaksiMembership as $index => $trans)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 16px 16px;">{{ $index + 1 }}</td>
                    <td style="padding: 16px 16px;">{{ \Carbon\Carbon::parse($trans->created_at)->format('d/m/Y H:i') }}</td>
                    <td style="padding: 16px 16px;">{{ $trans->member->nama_member ?? '-' }}</td>
                    <td style="padding: 16px 16px;">{{ $trans->paket->nama_paket ?? '-' }}</td>
                    <td style="padding: 16px 16px; font-weight: 600; color: #2563eb;">Rp {{ number_format($trans->total_bayar, 0, ',', '.') }}</td>
                    <td style="padding: 16px 16px;">{{ $trans->user->name ?? '-' }}</td>
                    <td style="padding: 16px 16px; text-align: center;">
                        <button onclick="detailTransaksi({{ $trans->id }})" 
                                style="background: #dbeafe; color: #2563eb; border: none; border-radius: 8px; padding: 8px; cursor: pointer;">
                            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if(count($transaksiMembership) == 0)
    <div style="text-align: center; padding: 40px;">
        <p style="color: #94a3b8;">Belum ada transaksi membership</p>
    </div>
    @endif
</div>

<script>
    function filterMember() {
        let status = document.getElementById('filterStatus').value;
        let url = new URL(window.location.href);
        if (status) url.searchParams.set('status', status);
        else url.searchParams.delete('status');
        window.location.href = url.toString();
    }
    
    function filterTransaksi() {
        let tanggal = document.getElementById('filterTanggalTransaksi').value;
        let url = new URL(window.location.href);
        if (tanggal) url.searchParams.set('tanggal', tanggal);
        else url.searchParams.delete('tanggal');
        window.location.href = url.toString();
    }
    
    function detailTransaksi(id) {
        fetch('/owner/laporan/member/detail/' + id)
            .then(response => response.json())
            .then(data => {
                alert('ID: ' + data.id + '\nMember: ' + data.member + '\nPaket: ' + data.paket + '\nTotal: ' + data.total);
            });
    }
</script>
@endsection
@extends('layouts.admin')

@section('title', 'Detail Transaksi')

@section('content')
<div class="mb-6">
    <a href="{{ route('admin.transaksi') }}" class="text-blue-600 hover:underline">← Kembali ke Daftar Transaksi</a>
</div>

<div class="bg-white rounded-lg shadow-md p-6">
    <h1 class="text-2xl font-bold text-gray-800 mb-4">Detail Transaksi Membership</h1>
    
    <div class="grid grid-cols-2 gap-4 mb-6">
        <div>
            <p class="text-gray-500 text-sm">No. Transaksi</p>
            <p class="font-semibold">#{{ $transaksi->id }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Tanggal</p>
            <p class="font-semibold">{{ \Carbon\Carbon::parse($transaksi->created_at)->format('d/m/Y H:i:s') }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Member</p>
            <p class="font-semibold">{{ $transaksi->member->nama_member ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">No HP</p>
            <p class="font-semibold">{{ $transaksi->member->no_hp ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Paket</p>
            <p class="font-semibold">{{ $transaksi->paket->nama_paket ?? '-' }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Durasi</p>
            <p class="font-semibold">{{ $transaksi->paket->durasi_hari ?? '-' }} hari</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Masa Aktif</p>
            <p class="font-semibold">{{ \Carbon\Carbon::parse($transaksi->tgl_mulai)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y') }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Total Bayar</p>
            <p class="font-semibold text-blue-600 text-lg">Rp {{ number_format($transaksi->total_bayar, 0, ',', '.') }}</p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Status</p>
            <p>
                @if($transaksi->status_member == 'aktif')
                    <span class="bg-green-100 text-green-800 px-2 py-1 rounded-full text-sm">Aktif</span>
                @else
                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded-full text-sm">Expired</span>
                @endif
            </p>
        </div>
        <div>
            <p class="text-gray-500 text-sm">Kasir</p>
            <p class="font-semibold">{{ $transaksi->user->name ?? '-' }}</p>
        </div>
    </div>
    
    <div class="border-t pt-4 mt-4">
        <p class="text-gray-500 text-sm">Keterangan</p>
        <p class="text-gray-700">Transaksi membership untuk member {{ $transaksi->member->nama_member ?? '-' }} dengan paket {{ $transaksi->paket->nama_paket ?? '-' }}</p>
    </div>
</div>
@endsection
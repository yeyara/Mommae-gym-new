<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class TransaksiMembershipExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggal;
    protected $paketId;

    public function __construct($tanggal = null, $paketId = null)
    {
        $this->tanggal = $tanggal;
        $this->paketId = $paketId;
    }

    public function collection()
    {
        return Transaksi::with('member', 'paket', 'user')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('created_at', $this->tanggal);
            })
            ->when($this->paketId, function($query) {
                return $query->where('paket_id', $this->paketId);
            })
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Tanggal',
            'Waktu',
            'Member',
            'No HP',
            'Paket',
            'Durasi',
            'Total Bayar',
            'Kasir',
            'Status'
        ];
    }

    public function map($transaksi): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $transaksi->created_at->format('d/m/Y'),
            $transaksi->created_at->format('H:i:s'),
            $transaksi->member->nama_member ?? '-',
            $transaksi->member->no_hp ?? '-',
            $transaksi->paket->nama_paket ?? '-',
            ($transaksi->paket->durasi_hari ?? 0) . ' hari',
            'Rp ' . number_format($transaksi->total_bayar, 0, ',', '.'),
            $transaksi->user->name ?? '-',
            $transaksi->status_member == 'aktif' ? 'Aktif' : 'Expired'
        ];
    }
}
<?php

namespace App\Exports;

use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;

class TransaksiMembershipExport implements FromCollection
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
        $data = Transaksi::with('member', 'paket', 'user')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('created_at', $this->tanggal);
            })
            ->when($this->paketId, function($query) {
                return $query->where('paket_id', $this->paketId);
            })
            ->latest()
            ->get()
            ->map(function($item, $index) {
                return [
                    $index + 1,
                    $item->created_at->format('d/m/Y'),
                    $item->created_at->format('H:i:s'),
                    $item->member->nama_member ?? '-',
                    $item->member->no_hp ?? '-',
                    $item->paket->nama_paket ?? '-',
                    ($item->paket->durasi_hari ?? 0) . ' hari',
                    'Rp ' . number_format($item->total_bayar, 0, ',', '.'),
                    $item->user->name ?? '-',
                    $item->status_member == 'aktif' ? 'Aktif' : 'Expired'
                ];
            });
        
        $header = [
            ['No', 'Tanggal', 'Waktu', 'Member', 'No HP', 'Paket', 'Durasi', 'Total Bayar', 'Kasir', 'Status']
        ];
        
        return collect($header)->concat($data);
    }
}
<?php

namespace App\Exports;

use App\Models\Checkin;
use Maatwebsite\Excel\Concerns\FromCollection;

class CheckinExport implements FromCollection
{
    protected $tanggal;

    public function __construct($tanggal = null)
    {
        $this->tanggal = $tanggal;
    }

    public function collection()
    {
        $data = Checkin::with('member')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('tgl_masuk', $this->tanggal);
            })
            ->latest()
            ->get()
            ->map(function($item, $index) {
                return [
                    $index + 1,
                    $item->tgl_masuk->format('d/m/Y'),
                    $item->tgl_masuk->format('H:i:s'),
                    $item->nama_member,
                    $item->no_hp,
                    $item->status_member == 'aktif' ? 'Aktif' : 'Expired',
                    $item->keterangan
                ];
            });
        
        $header = [
            ['No', 'Tanggal', 'Waktu', 'Nama Member', 'No HP', 'Status', 'Keterangan']
        ];
        
        return collect($header)->concat($data);
    }
}
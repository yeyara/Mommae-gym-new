<?php

namespace App\Exports;

use App\Models\Checkin;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class CheckinExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggal;

    public function __construct($tanggal = null)
    {
        $this->tanggal = $tanggal;
    }

    public function collection()
    {
        return Checkin::with('member')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('tgl_masuk', $this->tanggal);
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
            'Nama Member',
            'No HP',
            'Status',
            'Keterangan'
        ];
    }

    public function map($checkin): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $checkin->tgl_masuk->format('d/m/Y'),
            $checkin->tgl_masuk->format('H:i:s'),
            $checkin->nama_member,
            $checkin->no_hp,
            $checkin->status_member == 'aktif' ? 'Aktif' : 'Expired',
            $checkin->keterangan
        ];
    }
}
<?php

namespace App\Exports;

use App\Models\AktivitasLog;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class LogAktivitasExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggal;
    protected $role;

    public function __construct($tanggal = null, $role = null)
    {
        $this->tanggal = $tanggal;
        $this->role = $role;
    }

    public function collection()
    {
        return AktivitasLog::with('user')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('created_at', $this->tanggal);
            })
            ->when($this->role, function($query) {
                return $query->where('role', $this->role);
            })
            ->latest()
            ->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'Waktu',
            'User',
            'Role',
            'Aktivitas',
            'Keterangan',
            'IP Address'
        ];
    }

    public function map($log): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $log->created_at->format('d/m/Y H:i:s'),
            $log->nama_user,
            ucfirst($log->role),
            str_replace('_', ' ', ucfirst($log->aktivitas)),
            $log->keterangan,
            $log->ip_address
        ];
    }
}
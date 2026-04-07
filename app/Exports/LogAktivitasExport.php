<?php

namespace App\Exports;

use App\Models\AktivitasLog;
use Maatwebsite\Excel\Concerns\FromCollection;

class LogAktivitasExport implements FromCollection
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
        $data = AktivitasLog::with('user')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('created_at', $this->tanggal);
            })
            ->when($this->role, function($query) {
                return $query->where('role', $this->role);
            })
            ->latest()
            ->get()
            ->map(function($item, $index) {
                return [
                    $index + 1,
                    $item->created_at->format('d/m/Y H:i:s'),
                    $item->nama_user,
                    ucfirst($item->role),
                    str_replace('_', ' ', ucfirst($item->aktivitas)),
                    $item->keterangan,
                    $item->ip_address
                ];
            });
        
        $header = [
            ['No', 'Waktu', 'User', 'Role', 'Aktivitas', 'Keterangan', 'IP Address']
        ];
        
        return collect($header)->concat($data);
    }
}
<?php

namespace App\Exports;

use App\Models\Member;
use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Carbon\Carbon;

class MemberExport implements FromCollection
{
    protected $status;

    public function __construct($status = null)
    {
        $this->status = $status;
    }

    public function collection()
    {
        $members = Member::all();
        $data = [];

        foreach ($members as $index => $member) {
            $transaksi = Transaksi::where('member_id', $member->id)
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->latest()
                ->first();

            $status = $transaksi ? 'Aktif' : 'Expired';
            
            if ($this->status && $status != ucfirst($this->status)) {
                continue;
            }

            $data[] = [
                $index + 1,
                $member->nama_member,
                $member->no_hp,
                $transaksi ? $transaksi->paket->nama_paket : '-',
                $transaksi ? Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y') : '-',
                $status
            ];
        }
        
        $header = [
            ['No', 'Nama Member', 'No HP', 'Paket Terakhir', 'Masa Aktif', 'Status']
        ];
        
        return collect($header)->concat(collect($data));
    }
}
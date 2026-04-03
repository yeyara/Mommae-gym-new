<?php

namespace App\Exports;

use App\Models\Member;
use App\Models\Transaksi;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class MemberExport implements FromCollection, WithHeadings, WithMapping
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

        foreach ($members as $member) {
            $transaksi = Transaksi::where('member_id', $member->id)
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->latest()
                ->first();

            $status = $transaksi ? 'Aktif' : 'Expired';
            
            if ($this->status && $status != ucfirst($this->status)) {
                continue;
            }

            $data[] = (object) [
                'id' => $member->id,
                'nama_member' => $member->nama_member,
                'no_hp' => $member->no_hp,
                'paket' => $transaksi ? $transaksi->paket->nama_paket : '-',
                'expired' => $transaksi ? Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y') : '-',
                'status' => $status
            ];
        }

        return collect($data);
    }

    public function headings(): array
    {
        return [
            'No',
            'Nama Member',
            'No HP',
            'Paket Terakhir',
            'Masa Aktif',
            'Status'
        ];
    }

    public function map($member): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $member->nama_member,
            $member->no_hp,
            $member->paket,
            $member->expired,
            $member->status
        ];
    }
}
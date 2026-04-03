<?php

namespace App\Exports;

use App\Models\Penjualan;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PenjualanProdukExport implements FromCollection, WithHeadings, WithMapping
{
    protected $tanggal;
    protected $produkId;

    public function __construct($tanggal = null, $produkId = null)
    {
        $this->tanggal = $tanggal;
        $this->produkId = $produkId;
    }

    public function collection()
    {
        return Penjualan::with('produk', 'user')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('created_at', $this->tanggal);
            })
            ->when($this->produkId, function($query) {
                return $query->where('produk_id', $this->produkId);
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
            'Produk',
            'Kategori',
            'Jumlah',
            'Harga Satuan',
            'Total Harga',
            'Kasir'
        ];
    }

    public function map($penjualan): array
    {
        static $no = 0;
        $no++;

        return [
            $no,
            $penjualan->created_at->format('d/m/Y'),
            $penjualan->created_at->format('H:i:s'),
            $penjualan->produk->nama_produk ?? '-',
            $penjualan->produk->kategori ?? '-',
            $penjualan->jumlah_produk,
            'Rp ' . number_format($penjualan->produk->harga_produk ?? 0, 0, ',', '.'),
            'Rp ' . number_format($penjualan->total_harga, 0, ',', '.'),
            $penjualan->user->name ?? '-'
        ];
    }
}
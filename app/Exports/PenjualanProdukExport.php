<?php

namespace App\Exports;

use App\Models\Penjualan;
use Maatwebsite\Excel\Concerns\FromCollection;

class PenjualanProdukExport implements FromCollection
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
        $data = Penjualan::with('produk', 'user')
            ->when($this->tanggal, function($query) {
                return $query->whereDate('created_at', $this->tanggal);
            })
            ->when($this->produkId, function($query) {
                return $query->where('produk_id', $this->produkId);
            })
            ->latest()
            ->get()
            ->map(function($item, $index) {
                return [
                    $index + 1,
                    $item->created_at->format('d/m/Y'),
                    $item->created_at->format('H:i:s'),
                    $item->produk->nama_produk ?? '-',
                    $item->produk->kategori ?? '-',
                    $item->jumlah_produk,
                    'Rp ' . number_format($item->produk->harga_produk ?? 0, 0, ',', '.'),
                    'Rp ' . number_format($item->total_harga, 0, ',', '.'),
                    $item->user->name ?? '-'
                ];
            });
        
        $header = [
            ['No', 'Tanggal', 'Waktu', 'Produk', 'Kategori', 'Jumlah', 'Harga Satuan', 'Total Harga', 'Kasir']
        ];
        
        return collect($header)->concat($data);
    }
}
<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Produk;
use App\LogActivity;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanPenjualanController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        $produkId = $request->get('produk_id');
        
        $transaksiProduk = Penjualan::with('produk', 'user')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->when($produkId, function($query, $produkId) {
                return $query->where('produk_id', $produkId);
            })
            ->latest()
            ->get();
        
        $produks = Produk::all();
        
        $this->logActivity('view_laporan_penjualan', 'Owner melihat laporan penjualan produk');
        
        return view('owner.laporan_penjualan', compact('transaksiProduk', 'produks'));
    }
    
    public function detailProduk($id)
    {
        $penjualan = Penjualan::with('produk', 'user')->findOrFail($id);
        
        return response()->json([
            'id' => $penjualan->id,
            'waktu' => Carbon::parse($penjualan->created_at)->format('d/m/Y H:i:s'),
            'produk' => $penjualan->produk->nama_produk ?? '-',
            'kategori' => $penjualan->produk->kategori ?? '-',
            'harga' => 'Rp ' . number_format($penjualan->produk->harga_produk ?? 0, 0, ',', '.'),
            'jumlah' => $penjualan->jumlah_produk,
            'total' => 'Rp ' . number_format($penjualan->total_harga, 0, ',', '.'),
            'kasir' => $penjualan->user->name ?? '-'
        ]);
    }
    
   public function exportExcel(Request $request)
{
    $tanggal = $request->get('tanggal');
    $produkId = $request->get('produk_id');
    
    $data = Penjualan::with('produk', 'user')
        ->when($tanggal, function($query) use ($tanggal) {
            return $query->whereDate('created_at', $tanggal);
        })
        ->when($produkId, function($query) use ($produkId) {
            return $query->where('produk_id', $produkId);
        })
        ->latest()
        ->get();
    
    // Hitung total pendapatan dari data yang difilter
    $totalPendapatan = $data->sum('total_harga');
    
    $html = '<html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Penjualan Produk</title>
        <style>
            th { background-color: #4f81bd; color: white; padding: 8px; }
            td { padding: 6px; border: 1px solid #ddd; }
            table { border-collapse: collapse; width: 100%; }
            .total-row { background-color: #f2f2f2; font-weight: bold; }
        </style>
    </head>
    <body>
        <h2 style="text-align: center;">LAPORAN PENJUALAN PRODUK</h2>
        <p>Tanggal Export: ' . date('d/m/Y H:i:s') . '</p>
        <p>Filter Tanggal: ' . ($tanggal ?: 'Semua') . '</p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>';
    
    $no = 1;
    foreach ($data as $item) {
        $html .= '<tr>';
        $html .= '<td>' . $no++ . '</td>';
        $html .= '<td>' . $item->created_at->format('d/m/Y') . '</td>';
        $html .= '<td>' . $item->created_at->format('H:i:s') . '</td>';
        $html .= '<td>' . ($item->produk->nama_produk ?? '-') . '</td>';
        $html .= '<td>' . ($item->produk->kategori ?? '-') . '</td>';
        $html .= '<td>' . $item->jumlah_produk . '</td>';
        $html .= '<td>Rp ' . number_format($item->produk->harga_produk ?? 0, 0, ',', '.') . '</td>';
        $html .= '<td>Rp ' . number_format($item->total_harga, 0, ',', '.') . '</td>';
        $html .= '<td>' . ($item->user->name ?? '-') . '</td>';
        $html .= '</tr>';
    }
    
    // BARIS TOTAL PENDAPATAN
    $html .= '<tr class="total-row">
                <td colspan="7" style="text-align: right; font-weight: bold;">TOTAL PENDAPATAN</td>
                <td style="font-weight: bold; color: #2563eb;">Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</td>
                <td></td>
              </tr>';
    
    $html .= '</tbody>
        </table>
        <p style="margin-top:20px;">Dicetak dari Sistem Mommae Gym</p>
    </body>
    </html>';
    
    $filename = 'laporan_penjualan_' . date('Ymd_His') . '.xls';
    
    $this->logActivity('export_laporan_penjualan_excel', 'Owner mengekspor laporan penjualan ke Excel');
    
    return response($html)
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"')
        ->header('Cache-Control', 'max-age=0');
}

public function exportPdf(Request $request)
{
    $tanggal = $request->get('tanggal');
    $produkId = $request->get('produk_id');
    
    $data = Penjualan::with('produk', 'user')
        ->when($tanggal, function($query) use ($tanggal) {
            return $query->whereDate('created_at', $tanggal);
        })
        ->when($produkId, function($query) use ($produkId) {
            return $query->where('produk_id', $produkId);
        })
        ->latest()
        ->get();
    
    // Hitung total pendapatan dari data yang difilter
    $totalPendapatan = $data->sum('total_harga');
    
    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Penjualan Produk</title>
        <style>
            body { font-family: Arial, sans-serif; margin: 20px; }
            h2 { text-align: center; color: #2563eb; }
            table { width: 100%; border-collapse: collapse; }
            th { background-color: #3b82f6; color: white; padding: 8px; }
            td { padding: 6px; border: 1px solid #ddd; }
            .total-row { background-color: #f2f2f2; font-weight: bold; }
        </style>
    </head>
    <body>
        <h2>LAPORAN PENJUALAN PRODUK</h2>
        <p>Tanggal Export: ' . date('d/m/Y H:i:s') . '</p>
        <p>Filter Tanggal: ' . ($tanggal ?: 'Semua') . '</p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Produk</th>
                    <th>Kategori</th>
                    <th>Jumlah</th>
                    <th>Harga Satuan</th>
                    <th>Total Harga</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>';
    
    $no = 1;
    foreach ($data as $item) {
        $html .= '<tr>';
        $html .= '<td>' . $no++ . '</td>';
        $html .= '<td>' . $item->created_at->format('d/m/Y') . '</td>';
        $html .= '<td>' . $item->created_at->format('H:i:s') . '</td>';
        $html .= '<td>' . ($item->produk->nama_produk ?? '-') . '</td>';
        $html .= '<td>' . ($item->produk->kategori ?? '-') . '</td>';
        $html .= '<td>' . $item->jumlah_produk . '</td>';
        $html .= '<td>Rp ' . number_format($item->produk->harga_produk ?? 0, 0, ',', '.') . '</td>';
        $html .= '<td>Rp ' . number_format($item->total_harga, 0, ',', '.') . '</td>';
        $html .= '<td>' . ($item->user->name ?? '-') . '</td>';
        $html .= '</tr>';
    }
    
    // BARIS TOTAL PENDAPATAN
    $html .= '<tr class="total-row">
                <td colspan="7" style="text-align: right; font-weight: bold;">TOTAL PENDAPATAN</td>
                <td style="font-weight: bold; color: #2563eb;">Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</td>
                <td></td>
              </tr>';
    
    $html .= '</tbody>
        </table>
        <p style="margin-top:20px;">Dicetak dari Sistem Mommae Gym</p>
    </body>
    </html>';
    
    $filename = 'laporan_penjualan_' . date('Ymd_His') . '.pdf';
    
    $pdf = Pdf::loadHTML($html);
    $pdf->setPaper('A4', 'landscape');
    
    $this->logActivity('export_laporan_penjualan_pdf', 'Owner mengekspor laporan penjualan ke PDF');
    
    return $pdf->download($filename);
}
}
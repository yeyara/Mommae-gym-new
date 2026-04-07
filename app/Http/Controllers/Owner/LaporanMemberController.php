<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Transaksi;
use App\Models\Paket;
use App\LogActivity;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanMemberController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $status = $request->get('status');
        $tanggal = $request->get('tanggal');
        
        // Daftar Member
        $members = Member::all();
        $semuaMember = [];
        
        foreach ($members as $member) {
            $transaksi = Transaksi::where('member_id', $member->id)
                ->where('status_member', 'aktif')
                ->where('tgl_akhir', '>=', now())
                ->latest()
                ->first();
            
            if ($transaksi) {
                $memberStatus = 'Aktif';
                $expiredDate = Carbon::parse($transaksi->tgl_akhir)->format('d/m/Y');
                $paket = $transaksi->paket->nama_paket;
            } else {
                $memberStatus = 'Expired';
                $expiredDate = '-';
                $paket = '-';
            }
            
            if ($status && $memberStatus != ucfirst($status)) {
                continue;
            }
            
            $semuaMember[] = [
                'id' => $member->id,
                'nama_member' => $member->nama_member,
                'no_hp' => $member->no_hp,
                'paket' => $paket,
                'expired' => $expiredDate,
                'status' => $memberStatus
            ];
        }
        
        // Transaksi Membership
        $transaksiMembership = Transaksi::with('member', 'paket', 'user')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->latest()
            ->get();
        
        $this->logActivity('view_laporan_member', 'Owner melihat laporan member');
        
        return view('owner.laporan_member', compact('semuaMember', 'transaksiMembership'));
    }
    
    public function detail($id)
    {
        $transaksi = Transaksi::with('member', 'paket', 'user')->findOrFail($id);
        
        return response()->json([
            'id' => $transaksi->id,
            'waktu' => Carbon::parse($transaksi->created_at)->format('d/m/Y H:i:s'),
            'member' => $transaksi->member->nama_member ?? '-',
            'paket' => $transaksi->paket->nama_paket ?? '-',
            'total' => 'Rp ' . number_format($transaksi->total_bayar, 0, ',', '.'),
            'kasir' => $transaksi->user->name ?? '-'
        ]);
    }
    
    public function exportExcel(Request $request)
{
    $tanggal = $request->get('tanggal');
    
    $data = Transaksi::with('member', 'paket', 'user')
        ->when($tanggal, function($query, $tanggal) {
            return $query->whereDate('created_at', $tanggal);
        })
        ->latest()
        ->get();
    
    // Hitung total pendapatan dari data yang difilter
    $totalPendapatan = $data->sum('total_bayar');
    
    $html = '<html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Transaksi Membership</title>
        <style>
            th { background-color: #4f81bd; color: white; padding: 8px; }
            td { padding: 6px; border: 1px solid #ddd; }
            table { border-collapse: collapse; width: 100%; }
            .total-row { background-color: #f2f2f2; font-weight: bold; }
        </style>
    </head>
    <body>
        <h2 style="text-align: center;">LAPORAN TRANSAKSI MEMBERSHIP</h2>
        <p>Tanggal Export: ' . date('d/m/Y H:i:s') . '</p>
        <p>Filter Tanggal: ' . ($tanggal ?: 'Semua') . '</p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Member</th>
                    <th>Paket</th>
                    <th>Total</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>';
    
    $no = 1;
    foreach ($data as $item) {
        $html .= '<tr>';
        $html .= '<td>' . $no++ . '</td>';
        $html .= '<td>' . $item->created_at->format('d/m/Y H:i') . '</td>';
        $html .= '<td>' . ($item->member->nama_member ?? '-') . '</td>';
        $html .= '<td>' . ($item->paket->nama_paket ?? '-') . '</td>';
        $html .= '<td>Rp ' . number_format($item->total_bayar, 0, ',', '.') . '</td>';
        $html .= '<td>' . ($item->user->name ?? '-') . '</td>';
        $html .= '</tr>';
    }
    
    // BARIS TOTAL PENDAPATAN
    $html .= '<tr class="total-row">
                <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL PENDAPATAN</td>
                <td style="font-weight: bold; color: #2563eb;">Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</td>
                <td></td>
              <tr>';
    
    $html .= '</tbody>
        </table>
        <p style="margin-top:20px;">Dicetak dari Sistem Mommae Gym</p>
    </body>
    </html>';
    
    $filename = 'laporan_transaksi_membership_' . date('Ymd_His') . '.xls';
    
    $this->logActivity('export_laporan_transaksi_membership_excel', 'Owner mengekspor laporan transaksi membership ke Excel');
    
    return response($html)
        ->header('Content-Type', 'application/vnd.ms-excel')
        ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
}
    
    public function exportPdf(Request $request)
{
    $tanggal = $request->get('tanggal');
    
    $data = Transaksi::with('member', 'paket', 'user')
        ->when($tanggal, function($query, $tanggal) {
            return $query->whereDate('created_at', $tanggal);
        })
        ->latest()
        ->get();
    
    // Hitung total pendapatan dari data yang difilter
    $totalPendapatan = $data->sum('total_bayar');
    
    $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <title>Laporan Transaksi Membership</title>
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
        <h2>LAPORAN TRANSAKSI MEMBERSHIP</h2>
        <p>Tanggal Export: ' . date('d/m/Y H:i:s') . '</p>
        <p>Filter Tanggal: ' . ($tanggal ?: 'Semua') . '</p>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Waktu</th>
                    <th>Member</th>
                    <th>Paket</th>
                    <th>Total</th>
                    <th>Kasir</th>
                </tr>
            </thead>
            <tbody>';
    
    $no = 1;
    foreach ($data as $item) {
        $html .= '<tr>';
        $html .= '<td>' . $no++ . '</td>';
        $html .= '<td>' . $item->created_at->format('d/m/Y H:i') . '</td>';
        $html .= '<td>' . ($item->member->nama_member ?? '-') . '</td>';
        $html .= '<td>' . ($item->paket->nama_paket ?? '-') . '</td>';
        $html .= '<td>Rp ' . number_format($item->total_bayar, 0, ',', '.') . '</td>';
        $html .= '<td>' . ($item->user->name ?? '-') . '</td>';
        $html .= '</tr>';
    }
    
    // BARIS TOTAL PENDAPATAN
    $html .= '<tr class="total-row">
                <td colspan="4" style="text-align: right; font-weight: bold;">TOTAL PENDAPATAN</td>
                <td style="font-weight: bold; color: #2563eb;">Rp ' . number_format($totalPendapatan, 0, ',', '.') . '</td>
                <td></td>
              </tr>';
    
    $html .= '</tbody>
        </table>
        <p style="margin-top:20px;">Dicetak dari Sistem Mommae Gym</p>
    </body>
    </html>';
    
    $filename = 'laporan_transaksi_membership_' . date('Ymd_His') . '.pdf';
    
    $pdf = Pdf::loadHTML($html);
    $pdf->setPaper('A4', 'landscape');
    
    $this->logActivity('export_laporan_transaksi_membership_pdf', 'Owner mengekspor laporan transaksi membership ke PDF');
    
    return $pdf->download($filename);
}
}
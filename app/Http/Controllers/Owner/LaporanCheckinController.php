<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Checkin;
use App\Models\Member;
use App\LogActivity;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LaporanCheckinController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        
        // Total Kunjungan Hari Ini
        $totalKunjunganHariIni = Checkin::whereDate('tgl_masuk', today())->count();
        
        // Statistik Jam Sibuk (per jam)
        $jamSibuk = Checkin::selectRaw('HOUR(tgl_masuk) as jam, COUNT(*) as total')
            ->whereDate('tgl_masuk', $tanggal ?? today())
            ->groupBy('jam')
            ->orderBy('total', 'desc')
            ->first();
        
        $jamSibukLabel = $jamSibuk ? $jamSibuk->jam . ':00' : '-';
        $jamSibukTotal = $jamSibuk ? $jamSibuk->total : 0;
        
        // Member Paling Sering Datang
        $memberTeratas = Checkin::with('member')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('tgl_masuk', $tanggal);
            })
            ->selectRaw('member_id, COUNT(*) as total_kunjungan, MAX(tgl_masuk) as terakhir')
            ->groupBy('member_id')
            ->orderBy('total_kunjungan', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return [
                    'id' => $item->member_id,
                    'nama_member' => $item->member->nama_member ?? '-',
                    'no_hp' => $item->member->no_hp ?? '-',
                    'total_kunjungan' => $item->total_kunjungan,
                    'terakhir' => Carbon::parse($item->terakhir)->format('d/m/Y H:i')
                ];
            });
        
        $this->logActivity('view_laporan_checkin', 'Owner melihat laporan check-in');
        
        return view('owner.laporan_checkin', compact(
            'totalKunjunganHariIni',
            'jamSibukLabel',
            'jamSibukTotal',
            'memberTeratas',
            'tanggal'
        ));
    }
    
    public function exportExcel(Request $request)
    {
        $tanggal = $request->get('tanggal');
        
        $data = Checkin::with('member')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('tgl_masuk', $tanggal);
            })
            ->selectRaw('member_id, COUNT(*) as total_kunjungan, MAX(tgl_masuk) as terakhir')
            ->groupBy('member_id')
            ->orderBy('total_kunjungan', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return (object) [
                    'nama_member' => $item->member->nama_member ?? '-',
                    'no_hp' => $item->member->no_hp ?? '-',
                    'total_kunjungan' => $item->total_kunjungan,
                    'terakhir' => Carbon::parse($item->terakhir)->format('d/m/Y H:i')
                ];
            });
        
        $html = '<html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Member Paling Sering Datang</title>
            <style>
                th { background-color: #4f81bd; color: white; padding: 8px; }
                td { padding: 6px; border: 1px solid #ddd; }
                table { border-collapse: collapse; width: 100%; }
            </style>
        </head>
        <body>
            <h2 style="text-align: center;">MEMBER PALING SERING DATANG</h2>
            <p>Tanggal Export: ' . date('d/m/Y H:i:s') . '</p>
            <p>Filter Tanggal: ' . ($tanggal ?: 'Semua') . '</p>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Member</th>
                        <th>No HP</th>
                        <th>Total Kunjungan</th>
                        <th>Kunjungan Terakhir</th>
                    </tr>
                </thead>
                <tbody>';
        
        $no = 1;
        foreach ($data as $item) {
            $html .= '<tr>';
            $html .= '<td>' . $no++ . '</td>';
            $html .= '<td>' . $item->nama_member . '</td>';
            $html .= '<td>' . $item->no_hp . '</td>';
            $html .= '<td>' . $item->total_kunjungan . 'x' . '</td>';
            $html .= '<td>' . $item->terakhir . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody>
            </table>
            <p style="margin-top:20px;">Dicetak dari Sistem Mommae Gym</p>
        </body>
        </html>';
        
        $filename = 'laporan_checkin_member_teratas_' . date('Ymd_His') . '.xls';
        
        $this->logActivity('export_laporan_checkin_excel', 'Owner mengekspor laporan check-in ke Excel');
        
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
    
    public function exportPdf(Request $request)
    {
        $tanggal = $request->get('tanggal');
        
        $data = Checkin::with('member')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('tgl_masuk', $tanggal);
            })
            ->selectRaw('member_id, COUNT(*) as total_kunjungan, MAX(tgl_masuk) as terakhir')
            ->groupBy('member_id')
            ->orderBy('total_kunjungan', 'desc')
            ->limit(10)
            ->get()
            ->map(function($item) {
                return (object) [
                    'nama_member' => $item->member->nama_member ?? '-',
                    'no_hp' => $item->member->no_hp ?? '-',
                    'total_kunjungan' => $item->total_kunjungan,
                    'terakhir' => Carbon::parse($item->terakhir)->format('d/m/Y H:i')
                ];
            });
        
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Laporan Member Paling Sering Datang</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h2 { text-align: center; color: #2563eb; }
                table { width: 100%; border-collapse: collapse; }
                th { background-color: #3b82f6; color: white; padding: 8px; }
                td { padding: 6px; border: 1px solid #ddd; }
            </style>
        </head>
        <body>
            <h2>MEMBER PALING SERING DATANG</h2>
            <p>Tanggal Export: ' . date('d/m/Y H:i:s') . '</p>
            <p>Filter Tanggal: ' . ($tanggal ?: 'Semua') . '</p>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Member</th>
                        <th>No HP</th>
                        <th>Total Kunjungan</th>
                        <th>Kunjungan Terakhir</th>
                    </tr>
                </thead>
                <tbody>';
        
        $no = 1;
        foreach ($data as $item) {
            $html .= '<tr>';
            $html .= '<td>' . $no++ . '</td>';
            $html .= '<td>' . $item->nama_member . '</td>';
            $html .= '<td>' . $item->no_hp . '</td>';
            $html .= '<td>' . $item->total_kunjungan . 'x' . '</td>';
            $html .= '<td>' . $item->terakhir . '</td>';
            $html .= '</tr>';
        }
        
        $html .= '</tbody>
            </table>
            <p style="margin-top:20px;">Dicetak dari Sistem Mommae Gym</p>
        </body>
        </html>';
        
        $filename = 'laporan_checkin_member_teratas_' . date('Ymd_His') . '.pdf';
        
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'portrait');
        
        $this->logActivity('export_laporan_checkin_pdf', 'Owner mengekspor laporan check-in ke PDF');
        
        return $pdf->download($filename);
    }
}
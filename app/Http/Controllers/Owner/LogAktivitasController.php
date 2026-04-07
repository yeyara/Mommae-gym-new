<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\AktivitasLog;
use App\Models\User;
use App\LogActivity;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;

class LogAktivitasController extends Controller
{
    use LogActivity;
    
    public function index(Request $request)
    {
        $tanggal = $request->get('tanggal');
        $role = $request->get('role');
        
        // Data Log Aktivitas
        $logs = AktivitasLog::with('user')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->when($role, function($query, $role) {
                return $query->where('role', $role);
            })
            ->orderBy('created_at', 'desc')
            ->get();
        
        // Statistik Kasir
        $kasirAktif = User::where('role', 'kasir')->where('status_users', 'aktif')->count();
        $kasirNonaktif = User::where('role', 'kasir')->where('status_users', 'nonaktif')->count();
        $totalKasir = $kasirAktif + $kasirNonaktif;
        
        // Statistik Admin
        $adminAktif = User::where('role', 'admin')->where('status_users', 'aktif')->count();
        $adminNonaktif = User::where('role', 'admin')->where('status_users', 'nonaktif')->count();
        $totalAdmin = $adminAktif + $adminNonaktif;
        
        // Aktivitas Terbanyak
        $aktivitasTerbanyak = AktivitasLog::selectRaw('aktivitas, COUNT(*) as total')
            ->when($tanggal, function($query, $tanggal) {
                return $query->whereDate('created_at', $tanggal);
            })
            ->when($role, function($query, $role) {
                return $query->where('role', $role);
            })
            ->groupBy('aktivitas')
            ->orderBy('total', 'desc')
            ->limit(5)
            ->get();
        
        $totalLogs = $logs->count();
        
        $this->logActivity('view_log_aktivitas', 'Owner melihat log aktivitas');
        
        return view('owner.log_aktivitas', compact(
            'logs', 'kasirAktif', 'kasirNonaktif', 'totalKasir',
            'adminAktif', 'adminNonaktif', 'totalAdmin',
            'aktivitasTerbanyak', 'totalLogs', 'tanggal', 'role'
        ));
    }
    
    public function exportExcel(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        
        $data = AktivitasLog::with('user')
            ->whereDate('created_at', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Log Aktivitas</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h2 { text-align: center; color: #2563eb; margin-bottom: 20px; }
                .info { margin-bottom: 20px; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; }
                th { background-color: #4f81bd; color: white; padding: 8px; }
                td { padding: 6px; border: 1px solid #ddd; }
                .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #666; }
            </style>
        </head>
        <body>
            <h2>LOG AKTIVITAS</h2>
            <div class="info">
                <p><strong>Tanggal Export:</strong> ' . date('d/m/Y H:i:s') . '</p>
                <p><strong>Periode:</strong> ' . date('d/m/Y', strtotime($tanggal)) . '</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Keterangan</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>';
        
        $no = 1;
        foreach ($data as $log) {
            $html .= '<tr>
                        <td>' . $no++ . '</td>
                        <td>' . $log->created_at->format('d/m/Y H:i:s') . '</td>
                        <td>' . $log->nama_user . '</td>
                        <td>' . ucfirst($log->role) . '</td>
                        <td>' . str_replace('_', ' ', ucfirst($log->aktivitas)) . '</td>
                        <td>' . $log->keterangan . '</td>
                        <td>' . $log->ip_address . '</td>
                    </tr>';
        }
        
        $html .= '</tbody>
            </table>
            <div class="footer">
                <p>Dicetak dari Sistem Mommae Gym</p>
            </div>
        </body>
        </html>';
        
        $filename = 'log_aktivitas_' . date('Ymd') . '.xls';
        
        $this->logActivity('export_log_aktivitas_excel', 'Owner mengekspor log aktivitas ke Excel');
        
        return response($html)
            ->header('Content-Type', 'application/vnd.ms-excel')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
    
    public function exportPdf(Request $request)
    {
        $tanggal = $request->get('tanggal', date('Y-m-d'));
        
        $data = AktivitasLog::with('user')
            ->whereDate('created_at', $tanggal)
            ->orderBy('created_at', 'desc')
            ->get();
        
        $html = '<!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Log Aktivitas</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; }
                h2 { text-align: center; color: #2563eb; margin-bottom: 20px; }
                .info { margin-bottom: 20px; font-size: 12px; }
                table { width: 100%; border-collapse: collapse; }
                th { background-color: #3b82f6; color: white; padding: 8px; }
                td { padding: 6px; border: 1px solid #ddd; }
                .footer { margin-top: 20px; text-align: center; font-size: 10px; color: #666; }
            </style>
        </head>
        <body>
            <h2>LOG AKTIVITAS</h2>
            <div class="info">
                <p><strong>Tanggal Export:</strong> ' . date('d/m/Y H:i:s') . '</p>
                <p><strong>Periode:</strong> ' . date('d/m/Y', strtotime($tanggal)) . '</p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Role</th>
                        <th>Aktivitas</th>
                        <th>Keterangan</th>
                        <th>IP Address</th>
                    </tr>
                </thead>
                <tbody>';
        
        $no = 1;
        foreach ($data as $log) {
            $html .= '<tr>
                        <td>' . $no++ . '</td>
                        <td>' . $log->created_at->format('d/m/Y H:i:s') . '</td>
                        <td>' . $log->nama_user . '</td>
                        <td>' . ucfirst($log->role) . '</td>
                        <td>' . str_replace('_', ' ', ucfirst($log->aktivitas)) . '</td>
                        <td>' . $log->keterangan . '</td>
                        <td>' . $log->ip_address . '</td>
                    </tr>';
        }
        
        $html .= '</tbody>
            </table>
            <div class="footer">
                <p>Dicetak dari Sistem Mommae Gym</p>
            </div>
        </body>
        </html>';
        
        $filename = 'log_aktivitas_' . date('Ymd') . '.pdf';
        
        $pdf = Pdf::loadHTML($html);
        $pdf->setPaper('A4', 'landscape');
        
        $this->logActivity('export_log_aktivitas_pdf', 'Owner mengekspor log aktivitas ke PDF');
        
        return $pdf->download($filename);
    }
}
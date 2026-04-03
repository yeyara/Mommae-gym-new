<!DOCTYPE html>
<html>
<head>
    <title>Kartu Member - Mommae Gym</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: #f0f0f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 20px;
        }
        
        .kartu {
            width: 350px;
            background: linear-gradient(135deg, #2563eb, #1e40af);
            border-radius: 20px;
            box-shadow: 0 20px 35px rgba(0,0,0,0.3);
            overflow: hidden;
            position: relative;
        }
        
        .kartu::before {
            content: '';
            position: absolute;
            top: -50%;
            right: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1%, transparent 1%);
            background-size: 20px 20px;
            pointer-events: none;
        }
        
        .kartu-header {
            background: rgba(255,255,255,0.1);
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }
        
        .logo {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 10px;
        }
        
        .logo span {
            font-size: 35px;
        }
        
        .kartu-header h2 {
            color: white;
            margin: 0;
            font-size: 22px;
            letter-spacing: 2px;
        }
        
        .kartu-header p {
            color: rgba(255,255,255,0.8);
            margin: 5px 0 0;
            font-size: 12px;
        }
        
        .kartu-body {
            padding: 20px;
        }
        
        .member-photo {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            border: 3px solid white;
        }
        
        .member-photo span {
            font-size: 50px;
            color: white;
        }
        
        .member-info {
            text-align: center;
            color: white;
            margin-bottom: 20px;
        }
        
        .member-name {
            font-size: 20px;
            font-weight: bold;
            margin: 0 0 5px;
        }
        
        .member-hp {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
        }
        
        .member-since {
            font-size: 12px;
            opacity: 0.7;
            margin: 5px 0 0;
        }
        
        .paket-info {
            background: rgba(255,255,255,0.15);
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 15px;
        }
        
        .paket-item {
            display: flex;
            justify-content: space-between;
            color: white;
            font-size: 13px;
            padding: 5px 0;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }
        
        .paket-item:last-child {
            border-bottom: none;
        }
        
        .expired {
            text-align: center;
            color: white;
            font-size: 12px;
            background: rgba(0,0,0,0.3);
            padding: 8px;
            border-radius: 8px;
        }
        
        .qr-code {
            text-align: center;
            margin-top: 15px;
            padding: 10px;
            background: white;
            border-radius: 12px;
        }
        
        .qr-code p {
            margin: 0;
            font-size: 10px;
            color: #666;
        }
        
        .kartu-footer {
            background: rgba(0,0,0,0.2);
            padding: 12px;
            text-align: center;
            font-size: 10px;
            color: rgba(255,255,255,0.7);
        }
        
        .no-print {
            text-align: center;
            margin-top: 20px;
            margin-left: 20px;
        }
        
        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin: 5px;
            font-family: 'Poppins', sans-serif;
        }
        
        button:hover {
            background: #1d4ed8;
        }
        
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
                display: block;
            }
            .no-print {
                display: none;
            }
            .kartu {
                margin: 0;
                box-shadow: none;
            }
        }
    </style>
</head>
<body>
    <div class="kartu">
        <div class="kartu-header">
            <div class="logo">
                <span>🏋️</span>
            </div>
            <h2>MOMMAEGYM</h2>
            <p>Fitness Center</p>
        </div>
        
        <div class="kartu-body">
            <div class="member-photo">
                <span>👤</span>
            </div>
            
            <div class="member-info">
                <p class="member-name">{{ $member->nama_member }}</p>
                <p class="member-hp">{{ $member->no_hp }}</p>
                <p class="member-since">Member Sejak: {{ \Carbon\Carbon::parse($member->created_at)->format('d/m/Y') }}</p>
            </div>
            
            <div class="paket-info">
                @foreach($transaksis as $trans)
                <div class="paket-item">
                    <span>{{ $trans->paket->nama_paket }}</span>
                    <span>Rp {{ number_format($trans->paket->harga, 0, ',', '.') }}</span>
                </div>
                @endforeach
            </div>
            
            <div class="expired">
                📅 Masa Aktif: {{ \Carbon\Carbon::parse($transaksis->last()->tgl_akhir)->format('d/m/Y') }}
            </div>
            
            <div class="qr-code">
                <div style="font-size: 40px; margin-bottom: 5px;">📱</div>
                <p>Scan untuk check-in</p>
                <p style="font-size: 9px;">ID: {{ str_pad($member->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
        
        <div class="kartu-footer">
            <p>Tunjukkan kartu ini saat check-in</p>
            <p>💪 Sehat, Kuat, Berprestasi!</p>
        </div>
    </div>
    
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak Kartu</button>
        <button onclick="window.location.href='{{ route('kasir.membership.paket') }}'">✓ Selesai</button>
    </div>
    
    <script>
        // Auto print ketika halaman dimuat
        window.onload = function() {
            setTimeout(function() {
                window.print();
            }, 500);
        };
    </script>
</body>
</html>
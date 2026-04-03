<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembayaran - Mommae Gym</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            padding: 20px;
            margin: 0;
            background: #f5f5f5;
        }
        .struk {
            max-width: 350px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .header {
            text-align: center;
            border-bottom: 2px dashed #ddd;
            padding-bottom: 15px;
            margin-bottom: 15px;
        }
        .header h2 {
            margin: 0;
            color: #2563eb;
        }
        .header p {
            margin: 5px 0 0;
            color: #666;
            font-size: 12px;
        }
        .info {
            margin-bottom: 15px;
        }
        .info p {
            margin: 5px 0;
            font-size: 14px;
        }
        .items {
            border-top: 1px solid #ddd;
            border-bottom: 1px solid #ddd;
            padding: 10px 0;
            margin: 10px 0;
        }
        .item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 14px;
        }
        .total {
            display: flex;
            justify-content: space-between;
            font-weight: bold;
            font-size: 16px;
            margin-top: 10px;
            padding-top: 10px;
            border-top: 1px solid #ddd;
        }
        .footer {
            text-align: center;
            margin-top: 20px;
            font-size: 12px;
            color: #999;
        }
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .struk {
                box-shadow: none;
                padding: 0;
            }
            .no-print {
                display: none;
            }
        }
        .no-print {
            text-align: center;
            margin-top: 20px;
        }
        button {
            background: #2563eb;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            margin: 5px;
        }
        button:hover {
            background: #1d4ed8;
        }
        .card-link {
            background: #10b981;
        }
        .card-link:hover {
            background: #059669;
        }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <h2> MOMMAEGYM</h2>
            <p>Jl. Fitness No. 123, Kota Gym</p>
            <p>Telp: 0812-3456-7890</p>
            <p>{{ now()->format('d/m/Y H:i') }}</p>
        </div>
        
        <div class="info">
            <p><strong>Member:</strong> {{ $member->nama_member }}</p>
            <p><strong>No HP:</strong> {{ $member->no_hp }}</p>
            <p><strong>Kasir:</strong> {{ Auth::user()->name }}</p>
        </div>
        
        <div class="items">
            @foreach($transaksis as $trans)
            <div class="item">
                <span>{{ $trans->paket->nama_paket }}</span>
                <span>Rp {{ number_format($trans->paket->harga, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        
        <div class="total">
            <span>TOTAL</span>
            <span>Rp {{ number_format($total_bayar, 0, ',', '.') }}</span>
        </div>
        
        <div class="total" style="margin-top: 5px;">
            <span>BAYAR</span>
            <span>Rp {{ number_format($pembayaran['jumlah_bayar'], 0, ',', '.') }}</span>
        </div>
        
        <div class="total" style="color: #10b981;">
            <span>KEMBALIAN</span>
            <span>Rp {{ number_format($pembayaran['kembalian'], 0, ',', '.') }}</span>
        </div>
        
        <div style="margin-top: 15px; text-align: center; font-size: 12px; color: #666;">
            <p>Metode Pembayaran: {{ ucfirst($pembayaran['metode']) }}</p>
            <p>Terima kasih telah berolahraga di MommaeGym! 💪</p>
        </div>
        
        <div class="footer">
            <p>*** Simpan struk ini sebagai bukti pembayaran ***</p>
        </div>
    </div>
    
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak Struk</button>
        <button onclick="window.location.href='{{ route('kasir.membership.cetak.kartu', $member->id) }}'" class="card-link">
            🪪 Cetak Kartu Member
        </button>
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
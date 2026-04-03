<!DOCTYPE html>
<html>
<head>
    <title>Struk Penjualan - Mommae Gym</title>
    <style>
        body { font-family: 'Poppins', sans-serif; padding: 20px; background: #f5f5f5; }
        .struk { max-width: 350px; margin: 0 auto; background: white; padding: 20px; border-radius: 12px; }
        .header { text-align: center; border-bottom: 2px dashed #ddd; padding-bottom: 15px; margin-bottom: 15px; }
        .header h2 { margin: 0; color: #2563eb; }
        .total { display: flex; justify-content: space-between; font-weight: bold; font-size: 16px; margin-top: 10px; padding-top: 10px; border-top: 1px solid #ddd; }
        .kembalian { color: #10b981; }
        @media print { body { background: white; } .no-print { display: none; } }
        .no-print { text-align: center; margin-top: 20px; }
        button { background: #2563eb; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; margin: 5px; }
    </style>
</head>
<body>
    <div class="struk">
        <div class="header">
            <h2>MOMMAEGYM</h2>
            <p>Jl. Fitness No. 123, Kota Gym</p>
            <p>{{ now()->format('d/m/Y H:i') }}</p>
        </div>
        
        <div><strong>Kasir:</strong> {{ $kasir }}</div>
        
        <div style="border-top: 1px solid #ddd; border-bottom: 1px solid #ddd; padding: 10px 0; margin: 10px 0;">
            @foreach($items as $item)
            <div style="display: flex; justify-content: space-between; margin-bottom: 5px;">
                <span>{{ $item->produk->nama_produk }} x{{ $item->jumlah_produk }}</span>
                <span>Rp {{ number_format($item->total_harga, 0, ',', '.') }}</span>
            </div>
            @endforeach
        </div>
        
        <div class="total"><span>TOTAL</span><span>Rp {{ number_format($total_harga, 0, ',', '.') }}</span></div>
        <div class="total"><span>BAYAR</span><span>Rp {{ number_format($jumlah_bayar, 0, ',', '.') }}</span></div>
        <div class="total kembalian"><span>KEMBALIAN</span><span>Rp {{ number_format($kembalian, 0, ',', '.') }}</span></div>
        
        <div style="text-align: center; margin-top: 15px;">Terima kasih telah berbelanja! 💪</div>
    </div>
    
    <div class="no-print">
        <button onclick="window.print()">🖨️ Cetak Struk</button>
        <button onclick="window.location.href='{{ route('kasir.produk') }}'">Selesai</button>
    </div>
    
    <script>window.onload = function() { setTimeout(function() { window.print(); }, 500); };</script>
</body>
</html>
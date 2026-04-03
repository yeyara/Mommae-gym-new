<!DOCTYPE html>
<html>
<head>
    <title>Struk - {{ $transaksi->no_invoice }}</title>
    <style>
        body { font-family: sans-serif; font-size: 10px; width: 80mm; margin: 0 auto; padding: 5px; }
        .center { text-align: center; }
        .right { text-align: right; }
        hr { border: 0.5px dotted #000; margin: 5px 0; }
        table { width: 100%; border-collapse: collapse; }
    </style>
</head>
<body onload="window.print()">
    <div class="center">
        <h2>NAMA TOKO ANDA</h2>
        <p>Jl. Contoh No. 123 | Telp: 0812xxxxxx</p>
        <hr>
    </div>
    
    <p>
        **INVOICE**: {{ $transaksi->no_invoice }}<br>
        **Tgl**: {{ $transaksi->created_at->format('d/m/Y H:i') }}<br>
        **Kasir**: {{ $transaksi->kasir->nama_lengkap ?? 'Admin' }}
    </p>
    <hr>
    
    <table>
        @foreach($transaksi->item as $item)
        <tr>
            <td colspan="3">{{ $item->book->judul_buku }}</td>
        </tr>
        <tr>
            <td>{{ $item->qty }} x {{ number_format($item->harga_saat_jual) }}</td>
            <td class="right">{{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </table>
    <hr>
    
    <table>
        <tr><td>TOTAL</td><td class="right">{{ number_format($transaksi->total_bayar) }}</td></tr>
        <tr><td>BAYAR ({{ $transaksi->metode_pembayaran }})</td><td class="right">{{ number_format($transaksi->uang_dibayar) }}</td></tr>
        <tr><td>KEMBALIAN</td><td class="right"><strong>{{ number_format($transaksi->kembalian) }}</strong></td></tr>
    </table>

    <hr>
    <div class="center">
        <p>Terima kasih atas kunjungan Anda!</p>
    </div>
</body>
</html>
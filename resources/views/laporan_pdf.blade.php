<!DOCTYPE html>
<html>
<head>
    <title>Laporan Penjualan CokoPOS</title>
    <style>
        body { font-family: 'Helvetica', sans-serif; font-size: 11px; color: #333; }
        .header { text-align: center; border-bottom: 2px solid #2e7d32; padding-bottom: 10px; margin-bottom: 20px; }
        .header h2 { margin: 0; color: #2e7d32; font-size: 18px; }
        .header p { margin: 5px 0; color: #666; }
        
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th { background-color: #f8f9fa; padding: 10px; border: 1px solid #dee2e6; text-align: left; color: #2e7d32; }
        td { padding: 8px; border: 1px solid #dee2e6; vertical-align: middle; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .badge { padding: 3px 6px; border-radius: 4px; font-size: 10px; font-weight: bold; }
        .badge-ice { background-color: #e3f2fd; color: #1976d2; border: 1px solid #1976d2; }
        .badge-hot { background-color: #fff3e0; color: #e65100; border: 1px solid #e65100; }
        
        .total-container { float: right; width: 300px; }
        .total-row { display: table; width: 100%; margin-top: 5px; }
        .total-label { display: table-cell; font-weight: bold; font-size: 14px; }
        .total-value { display: table-cell; text-align: right; font-weight: bold; font-size: 16px; color: #2e7d32; }
        
        .footer { margin-top: 50px; text-align: center; font-style: italic; color: #999; border-top: 1px solid #eee; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>COKOPOS - LAPORAN PENJUALAN</h2>
        <p>Dicetak pada: {{ date('d F Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="10%">Waktu</th>
                <th width="35%">Nama Produk</th>
                <th width="15%" class="text-center">Varian</th>
                <th width="10%" class="text-center">Qty</th>
                <th width="15%" class="text-right">Subtotal</th>
                <th width="15%">Member</th>
            </tr>
        </thead>
        <tbody>
            @php $grandTotal = 0; @endphp
            @foreach($sales as $s)
            <tr>
                <td class="text-center">{{ $s->created_at->format('H:i') }}</td>
                <td><strong>{{ $s->product->name }}</strong></td>
                <td class="text-center">
                    @if($s->variant == 'Ice')
                        <span class="badge badge-ice">ICE</span>
                    @elseif($s->variant == 'Hot')
                        <span class="badge badge-hot">HOT</span>
                    @else
                        <span style="color: #ccc;">-</span>
                    @endif
                </td>
                <td class="text-center">{{ $s->qty }}</td>
                <td class="text-right">Rp {{ number_format($s->total_price) }}</td>
                <td>{{ $s->member->name ?? 'Umum' }}</td>
            </tr>
            @php $grandTotal += $s->total_price; @endphp
            @endforeach
        </tbody>
    </table>

    <div class="total-container">
        <div class="total-row">
            <div class="total-label">GRAND TOTAL</div>
            <div class="total-value">Rp {{ number_format($grandTotal) }}</div>
        </div>
    </div>

    <div style="clear: both;"></div>

    <div class="footer">
        Terima kasih telah menggunakan sistem kasir CokoPOS.
    </div>
</body>
</html>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $order->invoice_code }} - CleanWash Laundry</title>
    <style>
        body {
            font-family: "Courier New", Courier, monospace;
            font-size: 13px;
            color: #111;
            max-width: 420px;
            margin: 20px auto;
            padding: 16px;
            border: 1px dashed #999;
        }
        .center { text-align: center; }
        .right { text-align: right; }
        .line { border-top: 1px dashed #333; margin: 10px 0; }
        table { width: 100%; border-collapse: collapse; }
        td, th { padding: 4px 0; vertical-align: top; }
        .no-print { margin-bottom: 16px; text-align: center; }
        @media print {
            body { border: 0; margin: 0; }
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" style="padding: 6px 14px; cursor: pointer;">Cetak Nota</button>
        <a href="{{ route('orders.receipt-pdf', $order) }}" style="margin-left: 8px;">Download PDF</a>
    </div>

    <div class="center">
        <strong style="font-size: 16px;">CLEANWASH LAUNDRY</strong><br>
        Jl. Surya Kencana No. 10, Pamulang<br>
        Telp: 0812-3456-7890
    </div>

    <div class="line"></div>

    <table>
        <tr><td>No. Nota</td><td class="right"><strong>{{ $order->invoice_code }}</strong></td></tr>
        <tr><td>Tanggal</td><td class="right">{{ $order->order_date->format('d/m/Y') }}</td></tr>
        <tr><td>Est. Selesai</td><td class="right">{{ optional($order->estimated_done_date)->format('d/m/Y') ?? '-' }}</td></tr>
        <tr><td>Pelanggan</td><td class="right">{{ $order->customer->name }}</td></tr>
        <tr><td>No. HP</td><td class="right">{{ $order->customer->phone }}</td></tr>
        <tr><td>Kasir</td><td class="right">{{ $order->cashier?->name ?? '-' }}</td></tr>
    </table>

    <div class="line"></div>

    <table>
        @foreach($order->items as $item)
            <tr>
                <td colspan="2"><strong>{{ $item->service->name }}</strong></td>
            </tr>
            <tr>
                <td>{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->service->unit }} x Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
            </tr>
        @endforeach
    </table>

    <div class="line"></div>

    <table>
        @if($order->discount > 0)
            <tr>
                <td>Diskon</td>
                <td class="right">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
            </tr>
        @endif
        <tr>
            <td><strong>TOTAL</strong></td>
            <td class="right"><strong>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</strong></td>
        </tr>
        <tr>
            <td>Status Bayar</td>
            <td class="right">{{ strtoupper($order->payment_status_label) }} ({{ $order->payment_method_label }})</td>
        </tr>
        <tr>
            <td>Status Cucian</td>
            <td class="right">{{ strtoupper($order->status_label) }}</td>
        </tr>
    </table>

    <div class="line"></div>
    <div class="center" style="font-size: 11px;">
        Terima kasih telah menggunakan jasa CleanWash Laundry.<br>
        Simpan nota ini sebagai bukti pengambilan cucian.
    </div>
</body>
</html>

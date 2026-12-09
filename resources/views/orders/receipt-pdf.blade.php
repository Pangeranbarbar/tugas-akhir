<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Nota {{ $order->invoice_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 10px; margin-bottom: 14px; }
        .header h2 { margin: 0; color: #0d6efd; }
        .meta { width: 100%; margin-bottom: 14px; }
        .meta td { padding: 3px 0; }
        .items { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        .items th, .items td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        .items th { background: #f1f5f9; text-align: left; }
        .right { text-align: right; }
        .summary { width: 100%; border-collapse: collapse; }
        .summary td { padding: 4px 8px; }
        .total-row { background: #eff6ff; font-weight: bold; font-size: 14px; }
        .footer { margin-top: 24px; text-align: center; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>CLEANWASH LAUNDRY</h2>
        <div>Jl. Surya Kencana No. 10, Pamulang &bull; Telp: 0812-3456-7890</div>
    </div>

    <table class="meta">
        <tr>
            <td><strong>No. Nota:</strong> {{ $order->invoice_code }}</td>
            <td class="right"><strong>Tanggal:</strong> {{ $order->order_date->format('d/m/Y') }}</td>
        </tr>
        <tr>
            <td><strong>Pelanggan:</strong> {{ $order->customer->name }} ({{ $order->customer->phone }})</td>
            <td class="right"><strong>Est. Selesai:</strong> {{ optional($order->estimated_done_date)->format('d/m/Y') ?? '-' }}</td>
        </tr>
        <tr>
            <td><strong>Kasir:</strong> {{ $order->cashier?->name ?? '-' }}</td>
            <td class="right"><strong>Status:</strong> {{ $order->status_label }}</td>
        </tr>
    </table>

    <table class="items">
        <thead>
            <tr>
                <th>Layanan</th>
                <th class="right">Harga</th>
                <th class="right">Qty</th>
                <th class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($order->items as $item)
                <tr>
                    <td>{{ $item->service->name }}</td>
                    <td class="right">Rp {{ number_format($item->price, 0, ',', '.') }}/{{ $item->service->unit }}</td>
                    <td class="right">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->service->unit }}</td>
                    <td class="right">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <table class="summary">
        <tr>
            <td class="right">Diskon:</td>
            <td class="right" style="width: 140px;">- Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
        </tr>
        <tr class="total-row">
            <td class="right">TOTAL BAYAR:</td>
            <td class="right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
        </tr>
        <tr>
            <td class="right">Pembayaran:</td>
            <td class="right">{{ $order->payment_status_label }} ({{ $order->payment_method_label }})</td>
        </tr>
    </table>

    @if($order->notes)
        <p><strong>Catatan:</strong> {{ $order->notes }}</p>
    @endif

    <div class="footer">
        Terima kasih telah mempercayakan cucian Anda kepada CleanWash Laundry.<br>
        Nota ini sah sebagai bukti transaksi dan pengambilan cucian.
    </div>
</body>
</html>

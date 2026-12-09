<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Pendapatan CleanWash Laundry</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; }
        .header { text-align: center; border-bottom: 2px solid #0d6efd; padding-bottom: 8px; margin-bottom: 14px; }
        .header h2 { margin: 0; color: #0d6efd; }
        .summary { width: 100%; margin-bottom: 14px; border-collapse: collapse; }
        .summary td { border: 1px solid #cbd5e1; padding: 6px 10px; background: #f8fafc; }
        table.data { width: 100%; border-collapse: collapse; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 6px 8px; }
        table.data th { background: #e2e8f0; text-align: left; }
        .right { text-align: right; }
        .footer { margin-top: 20px; text-align: right; font-size: 10px; color: #64748b; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN PENDAPATAN CLEANWASH LAUNDRY</h2>
        <div>Periode: {{ \Carbon\Carbon::parse($startDate)->format('d/m/Y') }} s/d {{ \Carbon\Carbon::parse($endDate)->format('d/m/Y') }}</div>
    </div>

    <table class="summary">
        <tr>
            <td><strong>Total Order:</strong> {{ $summary['total_orders'] }} (Lunas: {{ $summary['paid_orders'] }}, Belum Bayar: {{ $summary['unpaid_orders'] }})</td>
            <td><strong>Pendapatan Masuk (Lunas):</strong> Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</td>
            <td><strong>Piutang:</strong> Rp {{ number_format($summary['pending_revenue'], 0, ',', '.') }}</td>
            <td><strong>Total Diskon:</strong> Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</td>
        </tr>
    </table>

    <table class="data">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Nota</th>
                <th>Pelanggan</th>
                <th>Kasir</th>
                <th>Status Cucian</th>
                <th>Metode</th>
                <th>Status Bayar</th>
                <th class="right">Diskon</th>
                <th class="right">Total</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $i => $order)
                <tr>
                    <td>{{ $i + 1 }}</td>
                    <td>{{ $order->order_date->format('d/m/Y') }}</td>
                    <td>{{ $order->invoice_code }}</td>
                    <td>{{ $order->customer->name }}</td>
                    <td>{{ $order->cashier?->name ?? '-' }}</td>
                    <td>{{ $order->status_label }}</td>
                    <td>{{ $order->payment_method_label }}</td>
                    <td>{{ $order->payment_status_label }}</td>
                    <td class="right">Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                    <td class="right">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" style="text-align: center;">Tidak ada data transaksi pada periode ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</body>
</html>

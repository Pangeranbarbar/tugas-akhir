@extends('layouts.app')

@section('title', 'Laporan Pendapatan')
@section('page_title', 'Laporan Pendapatan Laundry')

@section('content')
<div class="card p-3 mb-4">
    <form action="{{ route('reports.index') }}" method="GET" class="row g-2 align-items-end">
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal Mulai</label>
            <input type="date" name="start_date" class="form-control form-control-sm" value="{{ $startDate }}" required>
        </div>
        <div class="col-md-3">
            <label class="form-label small fw-semibold">Tanggal Akhir</label>
            <input type="date" name="end_date" class="form-control form-control-sm" value="{{ $endDate }}" required>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Status Bayar</label>
            <select name="payment_status" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach(\App\Models\Order::PAYMENT_STATUS_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ $paymentStatus === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small fw-semibold">Metode Bayar</label>
            <select name="payment_method" class="form-select form-select-sm">
                <option value="">Semua</option>
                @foreach(\App\Models\Order::PAYMENT_METHOD_LABELS as $key => $label)
                    <option value="{{ $key }}" {{ $paymentMethod === $key ? 'selected' : '' }}>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-sm btn-primary w-100">Tampilkan</button>
            <a href="{{ route('reports.pdf', request()->query()) }}" class="btn btn-sm btn-danger" title="Export PDF">
                <i class="bi bi-file-earmark-pdf"></i> PDF
            </a>
        </div>
    </form>
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Total Transaksi</div>
            <div class="fs-4 fw-bold">{{ $summary['total_orders'] }} Order</div>
            <small class="text-muted">Lunas: {{ $summary['paid_orders'] }} &bull; Belum: {{ $summary['unpaid_orders'] }}</small>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Pendapatan Masuk (Lunas)</div>
            <div class="fs-4 fw-bold text-success">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Piutang (Belum Bayar)</div>
            <div class="fs-4 fw-bold text-warning">Rp {{ number_format($summary['pending_revenue'], 0, ',', '.') }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Total Diskon Diberikan</div>
            <div class="fs-4 fw-bold text-secondary">Rp {{ number_format($summary['total_discount'], 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<div class="card p-3">
    <div class="table-responsive">
        <table class="table table-hover align-middle small mb-0">
            <thead class="table-light">
                <tr>
                    <th>Tanggal</th>
                    <th>Kode Nota</th>
                    <th>Pelanggan</th>
                    <th>Kasir</th>
                    <th>Metode</th>
                    <th>Status Bayar</th>
                    <th class="text-end">Diskon</th>
                    <th class="text-end">Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td class="fw-semibold">
                            <a href="{{ route('orders.show', $order) }}" class="text-decoration-none">{{ $order->invoice_code }}</a>
                        </td>
                        <td>{{ $order->customer->name }}</td>
                        <td>{{ $order->cashier?->name ?? '-' }}</td>
                        <td>{{ $order->payment_method_label }}</td>
                        <td>
                            <span class="badge bg-{{ $order->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </td>
                        <td class="text-end">Rp {{ number_format($order->discount, 0, ',', '.') }}</td>
                        <td class="text-end fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi pada periode yang dipilih.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

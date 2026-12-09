@extends('layouts.app')

@section('title', 'Dashboard Pelanggan')
@section('page_title', 'Dashboard Pelanggan')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Total Order Anda</div>
            <div class="fs-3 fw-bold">{{ $totalOrders }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Sedang Diproses</div>
            <div class="fs-3 fw-bold text-primary">{{ $activeOrders }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Siap Diambil</div>
            <div class="fs-3 fw-bold text-warning">{{ $readyOrders }}</div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-3">
        <div class="card p-3">
            <div class="text-muted small">Belum Dibayar</div>
            <div class="fs-3 fw-bold text-danger">{{ $unpaidOrders }}</div>
        </div>
    </div>
</div>

<div class="card p-3">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0">Riwayat &amp; Status Cucian Anda</h6>
        <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-primary">Semua Riwayat</a>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0 small">
            <thead class="table-light">
                <tr>
                    <th>Kode Nota</th>
                    <th>Tanggal Order</th>
                    <th>Estimasi Selesai</th>
                    <th>Total</th>
                    <th>Status Proses</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentOrders as $order)
                    <tr>
                        <td class="fw-semibold">{{ $order->invoice_code }}</td>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ optional($order->estimated_done_date)->format('d/m/Y') ?? '-' }}</td>
                        <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                        <td>
                            <span class="badge bg-{{ $order->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">
                                {{ $order->payment_status_label }}
                            </span>
                        </td>
                        <td class="text-end">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Lacak</a>
                            <a href="{{ route('orders.receipt-pdf', $order) }}" class="btn btn-sm btn-outline-danger">PDF</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">Anda belum memiliki order cucian.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Dashboard Staff')
@section('page_title', 'Dashboard Operasional')

@section('content')
<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Order Hari Ini</div>
                    <div class="fs-3 fw-bold">{{ $ordersToday }}</div>
                </div>
                <div class="bg-primary bg-opacity-10 text-primary rounded-3 p-3">
                    <i class="bi bi-bag-plus fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Sedang Diproses</div>
                    <div class="fs-3 fw-bold">{{ $inProgressCount }}</div>
                </div>
                <div class="bg-info bg-opacity-10 text-info rounded-3 p-3">
                    <i class="bi bi-arrow-repeat fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Siap Diambil</div>
                    <div class="fs-3 fw-bold">{{ $readyCount }}</div>
                </div>
                <div class="bg-warning bg-opacity-10 text-warning rounded-3 p-3">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="card stat-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-muted small">Pendapatan Bulan Ini</div>
                    <div class="fs-5 fw-bold text-success">Rp {{ number_format($revenueMonth, 0, ',', '.') }}</div>
                </div>
                <div class="bg-success bg-opacity-10 text-success rounded-3 p-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="fw-bold mb-0">Order Cucian Terbaru</h6>
                <div class="d-flex gap-2">
                    <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm">
                        <i class="bi bi-plus-lg me-1"></i> Order Baru
                    </a>
                    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">Lihat Semua</a>
                </div>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light">
                        <tr>
                            <th>Nota</th>
                            <th>Pelanggan</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Bayar</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->invoice_code }}</td>
                                <td>{{ $order->customer->name }}</td>
                                <td>{{ $order->order_date->format('d/m/Y') }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                                <td>
                                    <span class="badge bg-{{ $order->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">
                                        {{ $order->payment_status_label }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data order.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card p-3 mb-3">
            <h6 class="fw-bold mb-3">Ringkasan Keuangan</h6>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span class="text-muted">Pendapatan Hari Ini (Lunas)</span>
                <strong class="text-success">Rp {{ number_format($revenueToday, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span class="text-muted">Tagihan Belum Dibayar</span>
                <strong class="text-danger">Rp {{ number_format($unpaidTotal, 0, ',', '.') }}</strong>
            </div>
            <div class="d-flex justify-content-between py-2 border-bottom small">
                <span class="text-muted">Total Pelanggan</span>
                <strong>{{ $totalCustomers }} Orang</strong>
            </div>
            <div class="d-flex justify-content-between py-2 small">
                <span class="text-muted">Layanan Aktif</span>
                <strong>{{ $activeServices }} Paket</strong>
            </div>
        </div>

        <div class="card p-3">
            <h6 class="fw-bold mb-3">Distribusi Status Cucian</h6>
            @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
                <div class="d-flex justify-content-between align-items-center mb-2 small">
                    <span>
                        <span class="badge bg-{{ \App\Models\Order::STATUS_BADGES[$key] }} me-1">&nbsp;</span>
                        {{ $label }}
                    </span>
                    <span class="fw-bold">{{ $statusCounts[$key] ?? 0 }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

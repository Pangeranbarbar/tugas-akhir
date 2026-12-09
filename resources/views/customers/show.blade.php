@extends('layouts.app')

@section('title', 'Detail Pelanggan')
@section('page_title', 'Detail Pelanggan: ' . $customer->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Profil Pelanggan</h6>
            <div class="mb-2"><small class="text-muted d-block">Nama</small><strong>{{ $customer->name }}</strong></div>
            <div class="mb-2"><small class="text-muted d-block">No. HP</small><strong>{{ $customer->phone }}</strong></div>
            <div class="mb-2"><small class="text-muted d-block">Alamat</small><span>{{ $customer->address ?: '-' }}</span></div>
            <div class="mb-0"><small class="text-muted d-block">Catatan</small><span>{{ $customer->notes ?: '-' }}</span></div>
        </div>
    </div>
    <div class="col-lg-8">
        <div class="card p-4">
            <h6 class="fw-bold mb-3">Riwayat Order Cucian ({{ $customer->orders->count() }})</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode Nota</th>
                            <th>Tanggal</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Bayar</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($customer->orders as $order)
                            <tr>
                                <td class="fw-semibold">{{ $order->invoice_code }}</td>
                                <td>{{ $order->order_date->format('d/m/Y') }}</td>
                                <td>Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                                <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                                <td><span class="badge bg-{{ $order->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">{{ $order->payment_status_label }}</span></td>
                                <td class="text-end"><a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted py-3">Belum ada riwayat order.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

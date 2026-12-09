@extends('layouts.app')

@section('title', 'Data Order Cucian')
@section('page_title', auth()->user()->isPelanggan() ? 'Riwayat & Lacak Cucian' : 'Data Order Cucian')

@section('content')
<div class="card p-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <form action="{{ route('orders.index') }}" method="GET" class="row g-2 flex-grow-1">
            <div class="col-md-4">
                <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nota / nama / HP..." value="{{ $search }}">
            </div>
            <div class="col-md-3">
                <select name="status" class="form-select form-select-sm">
                    <option value="">-- Semua Status Proses --</option>
                    @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ $status === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="payment_status" class="form-select form-select-sm">
                    <option value="">-- Semua Status Bayar --</option>
                    @foreach(\App\Models\Order::PAYMENT_STATUS_LABELS as $key => $label)
                        <option value="{{ $key }}" {{ $paymentStatus === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-sm btn-primary w-100">Filter</button>
                <a href="{{ route('orders.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            </div>
        </form>

        @if(auth()->user()->isStaff())
            <a href="{{ route('orders.create') }}" class="btn btn-primary btn-sm flex-shrink-0">
                <i class="bi bi-plus-lg me-1"></i> Order Baru
            </a>
        @endif
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Kode Nota</th>
                    <th>Pelanggan</th>
                    <th>Tgl Masuk</th>
                    <th>Estimasi Selesai</th>
                    <th>Total</th>
                    <th>Status Proses</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="fw-bold">{{ $order->invoice_code }}</td>
                        <td>
                            <div>{{ $order->customer->name }}</div>
                            <small class="text-muted">{{ $order->customer->phone }}</small>
                        </td>
                        <td>{{ $order->order_date->format('d/m/Y') }}</td>
                        <td>{{ optional($order->estimated_done_date)->format('d/m/Y') ?? '-' }}</td>
                        <td class="fw-semibold">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                        <td><span class="badge bg-{{ $order->status_badge }}">{{ $order->status_label }}</span></td>
                        <td>
                            <span class="badge bg-{{ $order->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">
                                {{ $order->payment_status_label }}
                            </span>
                            <div class="text-muted" style="font-size: 0.72rem;">{{ $order->payment_method_label }}</div>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('orders.show', $order) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                            <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Nota">
                                <i class="bi bi-printer"></i>
                            </a>
                            <a href="{{ route('orders.receipt-pdf', $order) }}" class="btn btn-sm btn-outline-danger" title="Download PDF">
                                <i class="bi bi-file-earmark-pdf"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">Tidak ada data order yang ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $orders->links() }}
    </div>
</div>
@endsection

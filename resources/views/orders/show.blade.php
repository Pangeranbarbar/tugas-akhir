@extends('layouts.app')

@section('title', 'Detail Order ' . $order->invoice_code)
@section('page_title', 'Detail Order: ' . $order->invoice_code)

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <a href="{{ route('orders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
    <div class="d-flex gap-2">
        <a href="{{ route('orders.receipt', $order) }}" target="_blank" class="btn btn-outline-primary btn-sm">
            <i class="bi bi-printer me-1"></i> Cetak Nota
        </a>
        <a href="{{ route('orders.receipt-pdf', $order) }}" class="btn btn-danger btn-sm">
            <i class="bi bi-file-earmark-pdf me-1"></i> Download Nota PDF
        </a>
        @if(auth()->user()->isAdmin())
            <form action="{{ route('orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Hapus order ini secara permanen?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger btn-sm">
                    <i class="bi bi-trash me-1"></i> Hapus
                </button>
            </form>
        @endif
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="card p-4 mb-4">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="fw-bold mb-1">{{ $order->invoice_code }}</h5>
                    <div class="text-muted small">
                        Tanggal Masuk: {{ $order->order_date->format('d M Y') }} &bull;
                        Estimasi Selesai: {{ optional($order->estimated_done_date)->format('d M Y') ?? '-' }}
                    </div>
                </div>
                <div class="text-end">
                    <span class="badge bg-{{ $order->status_badge }} fs-6">{{ $order->status_label }}</span>
                </div>
            </div>

            <div class="row g-3 bg-light rounded p-3 mb-4 small">
                <div class="col-md-6">
                    <div class="text-muted">Pelanggan</div>
                    <div class="fw-bold">{{ $order->customer->name }}</div>
                    <div>{{ $order->customer->phone }}</div>
                    <div class="text-muted">{{ $order->customer->address ?: '-' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="text-muted">Kasir Penanggung Jawab</div>
                    <div class="fw-bold">{{ $order->cashier?->name ?? '-' }}</div>
                    <div class="mt-1">
                        Pembayaran:
                        <span class="badge bg-{{ $order->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">
                            {{ $order->payment_status_label }}
                        </span>
                        ({{ $order->payment_method_label }})
                    </div>
                    @if($order->notes)
                        <div class="mt-1 text-muted">Catatan: {{ $order->notes }}</div>
                    @endif
                </div>
            </div>

            <h6 class="fw-bold mb-2">Rincian Layanan Cucian</h6>
            <div class="table-responsive">
                <table class="table table-bordered align-middle small mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Layanan</th>
                            <th class="text-end">Harga</th>
                            <th class="text-center">Qty / Berat</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>{{ $item->service->name }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }} / {{ $item->service->unit }}</td>
                                <td class="text-center">{{ rtrim(rtrim(number_format($item->quantity, 2, '.', ''), '0'), '.') }} {{ $item->service->unit }}</td>
                                <td class="text-end fw-semibold">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Diskon</th>
                            <th class="text-end text-danger">- Rp {{ number_format($order->discount, 0, ',', '.') }}</th>
                        </tr>
                        <tr class="table-primary">
                            <th colspan="3" class="text-end">Total Bayar</th>
                            <th class="text-end fs-6">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="card p-4">
            <h6 class="fw-bold mb-3">Riwayat Status Proses Cucian</h6>
            <ul class="list-group list-group-flush small">
                @foreach($order->statusLogs as $log)
                    <li class="list-group-item px-0 d-flex justify-content-between align-items-start">
                        <div>
                            <span class="badge bg-{{ \App\Models\Order::STATUS_BADGES[$log->status] ?? 'secondary' }} me-2">
                                {{ $log->status_label }}
                            </span>
                            <span>{{ $log->note }}</span>
                            @if($log->updater)
                                <div class="text-muted mt-1" style="font-size: 0.75rem;">Oleh: {{ $log->updater->name }}</div>
                            @endif
                        </div>
                        <span class="text-muted">{{ $log->created_at->format('d/m/Y H:i') }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>

    @if(auth()->user()->isStaff())
        <div class="col-lg-4">
            <div class="card p-4 mb-4">
                <h6 class="fw-bold mb-3">Update Status Proses</h6>
                <form action="{{ route('orders.update-status', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Cucian</label>
                        <select name="status" class="form-select">
                            @foreach(\App\Models\Order::STATUS_LABELS as $key => $label)
                                <option value="{{ $key }}" {{ $order->status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Catatan Log (Opsional)</label>
                        <input type="text" name="note" class="form-control" placeholder="Misal: Sedang dicuci di mesin 1">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Simpan Status</button>
                </form>
            </div>

            <div class="card p-4">
                <h6 class="fw-bold mb-3">Update Pembayaran</h6>
                <form action="{{ route('orders.update-payment', $order) }}" method="POST">
                    @csrf
                    @method('PATCH')
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Status Pembayaran</label>
                        <select name="payment_status" class="form-select">
                            @foreach(\App\Models\Order::PAYMENT_STATUS_LABELS as $key => $label)
                                <option value="{{ $key }}" {{ $order->payment_status === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Metode Pembayaran</label>
                        <select name="payment_method" class="form-select">
                            @foreach(\App\Models\Order::PAYMENT_METHOD_LABELS as $key => $label)
                                <option value="{{ $key }}" {{ $order->payment_method === $key ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <button type="submit" class="btn btn-success w-100">Perbarui Pembayaran</button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

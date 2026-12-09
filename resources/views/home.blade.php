@extends('layouts.guest')

@section('title', 'CleanWash Laundry - Sistem Informasi Laundry')

@section('content')
<section class="hero-section py-5">
    <div class="container py-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-7">
                <span class="badge bg-info text-dark mb-3 px-3 py-2">Cepat &bull; Bersih &bull; Terpantau Online</span>
                <h1 class="display-5 fw-bold mb-3">Kelola &amp; Pantau Cucian Anda Lebih Mudah</h1>
                <p class="lead text-light opacity-75 mb-4">
                    CleanWash Laundry menghadirkan pencatatan order terstruktur, nota digital PDF, serta pelacakan status proses cucian secara real-time.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    <a href="#lacak" class="btn btn-light btn-lg fw-semibold text-primary">
                        <i class="bi bi-search me-1"></i> Lacak Cucian
                    </a>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Sistem
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-5" id="lacak">
                <div class="card text-dark p-4">
                    <h5 class="fw-bold mb-2"><i class="bi bi-qr-code-scan text-primary me-2"></i>Cek Status Cucian</h5>
                    <p class="text-muted small mb-3">Masukkan kode nota (contoh: <code>LND-{{ now()->format('Ymd') }}-001</code>) untuk melihat progres cucian Anda.</p>
                    <form action="{{ route('home') }}#lacak" method="GET">
                        <div class="input-group mb-2">
                            <input type="text" name="invoice" class="form-control" placeholder="Masukkan Kode Nota..." value="{{ $invoiceCode }}" required>
                            <button class="btn btn-primary" type="submit">Cek Status</button>
                        </div>
                    </form>

                    @if($invoiceCode !== '')
                        <hr>
                        @if($trackedOrder)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong>{{ $trackedOrder->invoice_code }}</strong>
                                <span class="badge bg-{{ $trackedOrder->status_badge }}">{{ $trackedOrder->status_label }}</span>
                            </div>
                            <div class="small text-muted mb-2">
                                Pelanggan: <strong>{{ $trackedOrder->customer->name }}</strong><br>
                                Estimasi Selesai: <strong>{{ optional($trackedOrder->estimated_done_date)->format('d M Y') ?? '-' }}</strong><br>
                                Pembayaran:
                                <span class="badge bg-{{ $trackedOrder->payment_status === 'lunas' ? 'success' : 'warning text-dark' }}">
                                    {{ $trackedOrder->payment_status_label }}
                                </span>
                            </div>
                            <div class="small fw-semibold mb-1">Riwayat Proses:</div>
                            <ul class="list-group list-group-flush small">
                                @foreach($trackedOrder->statusLogs as $log)
                                    <li class="list-group-item px-0 py-1 d-flex justify-content-between">
                                        <span><strong>{{ $log->status_label }}</strong> &mdash; {{ $log->note }}</span>
                                        <span class="text-muted">{{ $log->created_at->format('d/m H:i') }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        @else
                            <div class="alert alert-warning mb-0 small">
                                Kode nota <strong>{{ $invoiceCode }}</strong> tidak ditemukan. Pastikan kode yang dimasukkan sudah benar.
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

<section class="py-5" id="layanan">
    <div class="container">
        <div class="text-center mb-4">
            <h2 class="fw-bold">Daftar Layanan &amp; Tarif Laundry</h2>
            <p class="text-muted">Pilihan paket pencucian higienis dengan harga transparan dan estimasi waktu yang jelas.</p>
        </div>
        <div class="row g-4">
            @forelse($services as $service)
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 p-4">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h5 class="fw-bold mb-0">{{ $service->name }}</h5>
                            <span class="badge bg-primary-subtle text-primary">{{ $service->estimated_days }} Hari</span>
                        </div>
                        <div class="fs-4 fw-bold text-primary mb-2">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                            <span class="fs-6 fw-normal text-muted">/ {{ $service->unit }}</span>
                        </div>
                        <p class="text-muted small mb-0">{{ $service->description ?: 'Layanan laundry berkualitas dan terjamin kebersihannya.' }}</p>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center text-muted">Belum ada layanan tersedia.</div>
            @endforelse
        </div>
    </div>
</section>
@endsection

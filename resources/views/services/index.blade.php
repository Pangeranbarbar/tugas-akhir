@extends('layouts.app')

@section('title', 'Paket & Layanan')
@section('page_title', 'Manajemen Paket & Layanan Laundry')

@section('content')
<div class="card p-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <form action="{{ route('services.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari layanan..." value="{{ $search }}">
            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            @if($search !== '')
                <a href="{{ route('services.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('services.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-plus-lg me-1"></i> Tambah Layanan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Nama Layanan</th>
                    <th>Harga</th>
                    <th>Satuan</th>
                    <th>Estimasi</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($services as $service)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $service->name }}</div>
                            <small class="text-muted">{{ $service->description }}</small>
                        </td>
                        <td class="fw-semibold">Rp {{ number_format($service->price, 0, ',', '.') }}</td>
                        <td>{{ $service->unit }}</td>
                        <td>{{ $service->estimated_days }} Hari</td>
                        <td>
                            <span class="badge bg-{{ $service->is_active ? 'success' : 'secondary' }}">
                                {{ $service->is_active ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('services.edit', $service) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            <form action="{{ route('services.destroy', $service) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $services->links() }}</div>
</div>
@endsection

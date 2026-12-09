@extends('layouts.app')

@section('title', 'Data Pelanggan')
@section('page_title', 'Data Pelanggan')

@section('content')
<div class="card p-3">
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2 mb-3">
        <form action="{{ route('customers.index') }}" method="GET" class="d-flex gap-2">
            <input type="text" name="q" class="form-control form-control-sm" placeholder="Cari nama / HP / alamat..." value="{{ $search }}">
            <button type="submit" class="btn btn-sm btn-primary">Cari</button>
            @if($search !== '')
                <a href="{{ route('customers.index') }}" class="btn btn-sm btn-outline-secondary">Reset</a>
            @endif
        </form>
        <a href="{{ route('customers.create') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-person-plus me-1"></i> Tambah Pelanggan
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Nama Pelanggan</th>
                    <th>No. HP</th>
                    <th>Alamat</th>
                    <th class="text-center">Jumlah Order</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($customers as $customer)
                    <tr>
                        <td class="fw-semibold">
                            {{ $customer->name }}
                            @if($customer->user_id)
                                <span class="badge bg-info-subtle text-info border border-info-subtle ms-1">Akun Terdaftar</span>
                            @endif
                        </td>
                        <td>{{ $customer->phone }}</td>
                        <td>{{ $customer->address ?: '-' }}</td>
                        <td class="text-center"><span class="badge bg-secondary">{{ $customer->orders_count }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-sm btn-outline-primary">Riwayat</a>
                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                            <form action="{{ route('customers.destroy', $customer) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data pelanggan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data pelanggan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">{{ $customers->links() }}</div>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Layanan')
@section('page_title', 'Edit Paket Layanan')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-6">
        <div class="card p-4">
            <form action="{{ route('services.update', $service) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Layanan</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name', $service->name) }}" required>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Satuan</label>
                        <select name="unit" class="form-select" required>
                            <option value="kg" {{ old('unit', $service->unit) === 'kg' ? 'selected' : '' }}>kg</option>
                            <option value="pcs" {{ old('unit', $service->unit) === 'pcs' ? 'selected' : '' }}>pcs</option>
                            <option value="meter" {{ old('unit', $service->unit) === 'meter' ? 'selected' : '' }}>meter</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga (Rp)</label>
                        <input type="number" name="price" class="form-control" min="500" value="{{ old('price', $service->price) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Estimasi (Hari)</label>
                        <input type="number" name="estimated_days" class="form-control" min="1" max="30" value="{{ old('estimated_days', $service->estimated_days) }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi</label>
                    <textarea name="description" class="form-control" rows="2">{{ old('description', $service->description) }}</textarea>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" name="is_active" value="1" class="form-check-input" id="isActive" {{ old('is_active', $service->is_active) ? 'checked' : '' }}>
                    <label class="form-check-label" for="isActive">Layanan Aktif</label>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                    <a href="{{ route('services.index') }}" class="btn btn-outline-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

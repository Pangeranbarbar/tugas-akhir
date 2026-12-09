@extends('layouts.guest')

@section('title', '403 - Akses Ditolak')

@section('content')
<div class="container py-5 text-center">
    <div class="card p-5 mx-auto" style="max-width: 520px;">
        <div class="display-1 fw-bold text-danger">403</div>
        <h4 class="fw-bold mb-2">Akses Ditolak</h4>
        <p class="text-muted mb-4">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}</p>
        <div>
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary me-2">Kembali</a>
            <a href="{{ route('home') }}" class="btn btn-primary">Ke Beranda</a>
        </div>
    </div>
</div>
@endsection

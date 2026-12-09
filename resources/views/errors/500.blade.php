@extends('layouts.guest')

@section('title', '500 - Terjadi Kesalahan Server')

@section('content')
<div class="container py-5 text-center">
    <div class="card p-5 mx-auto" style="max-width: 520px;">
        <div class="display-1 fw-bold text-warning">500</div>
        <h4 class="fw-bold mb-2">Terjadi Kesalahan Sistem</h4>
        <p class="text-muted mb-4">Mohon maaf, terjadi kendala pada server. Silakan coba beberapa saat lagi.</p>
        <div>
            <a href="{{ route('home') }}" class="btn btn-primary">Ke Beranda</a>
        </div>
    </div>
</div>
@endsection

@extends('layouts.guest')

@section('title', '404 - Halaman Tidak Ditemukan')

@section('content')
<div class="container py-5 text-center">
    <div class="card p-5 mx-auto" style="max-width: 520px;">
        <div class="display-1 fw-bold text-primary">404</div>
        <h4 class="fw-bold mb-2">Halaman Tidak Ditemukan</h4>
        <p class="text-muted mb-4">Maaf, halaman atau data yang Anda cari tidak tersedia.</p>
        <div>
            <a href="{{ route('home') }}" class="btn btn-primary">Ke Beranda</a>
        </div>
    </div>
</div>
@endsection

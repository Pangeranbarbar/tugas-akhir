@extends('layouts.guest')

@section('title', 'Masuk - CleanWash Laundry')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4">
                <div class="text-center mb-4">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 56px; height: 56px;">
                        <i class="bi bi-droplet-fill fs-3"></i>
                    </div>
                    <h4 class="fw-bold mb-1">Masuk ke Sistem Laundry</h4>
                    <p class="text-muted small mb-0">Silakan masuk menggunakan akun Anda</p>
                </div>

                @if($errors->any())
                    <div class="alert alert-danger small">
                        @foreach($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" placeholder="contoh@laundry.test" required autofocus>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Kata Sandi</label>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan kata sandi" required>
                    </div>
                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember">
                        <label class="form-check-label small" for="remember">Ingat saya</label>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>

                <div class="text-center mt-3 small">
                    Belum punya akun pelanggan? <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Daftar di sini</a>
                </div>

                <hr class="my-4">
                <div class="bg-light rounded p-3 small">
                    <div class="fw-bold mb-1 text-dark">Akun Demo (Seeder):</div>
                    <div><strong>Admin:</strong> <code>admin@laundry.test</code> / <code>password123</code></div>
                    <div><strong>Kasir:</strong> <code>kasir@laundry.test</code> / <code>password123</code></div>
                    <div><strong>Pelanggan:</strong> <code>pelanggan@laundry.test</code> / <code>password123</code></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

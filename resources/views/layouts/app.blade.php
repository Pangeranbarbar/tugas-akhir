<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - CleanWash Laundry</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --cw-primary: #0d6efd;
            --cw-sidebar-bg: #0f172a;
            --cw-sidebar-text: #cbd5e1;
            --cw-bg: #f1f5f9;
        }
        body {
            background-color: var(--cw-bg);
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
        }
        .sidebar {
            width: 260px;
            min-height: 100vh;
            background: var(--cw-sidebar-bg);
            color: var(--cw-sidebar-text);
            flex-shrink: 0;
        }
        .sidebar .brand {
            padding: 1.25rem 1.25rem;
            border-bottom: 1px solid rgba(255,255,255,0.08);
        }
        .sidebar .nav-link {
            color: var(--cw-sidebar-text);
            padding: 0.65rem 1rem;
            border-radius: 0.5rem;
            margin: 0.15rem 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-weight: 500;
            transition: all 0.15s ease;
        }
        .sidebar .nav-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }
        .sidebar .nav-link.active {
            background: var(--cw-primary);
            color: #fff;
        }
        .sidebar-heading {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            padding: 0.85rem 1.25rem 0.25rem;
            font-weight: 700;
        }
        .main-wrapper {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.75rem 1.5rem;
        }
        .card {
            border: 0;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.08);
            border-radius: 0.75rem;
        }
        .stat-card {
            transition: transform 0.15s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
        }
        @media (max-width: 991.98px) {
            .sidebar {
                position: fixed;
                left: -260px;
                top: 0;
                bottom: 0;
                z-index: 1045;
                transition: left 0.25s ease;
            }
            .sidebar.show {
                left: 0;
            }
        }
    </style>
    @stack('styles')
</head>
<body>
<div class="d-flex">
    <!-- Sidebar -->
    <aside class="sidebar d-flex flex-column" id="appSidebar">
        <div class="brand d-flex align-items-center justify-content-between">
            <a href="{{ route('dashboard') }}" class="text-decoration-none text-white d-flex align-items-center gap-2">
                <span class="bg-primary rounded-3 p-2 d-inline-flex">
                    <i class="bi bi-droplet-fill fs-5 text-white"></i>
                </span>
                <div>
                    <div class="fw-bold lh-1">CleanWash</div>
                    <small class="text-secondary" style="font-size: 0.72rem;">Sistem Laundry</small>
                </div>
            </a>
            <button class="btn btn-sm btn-outline-light d-lg-none" type="button" onclick="toggleSidebar()">
                <i class="bi bi-x-lg"></i>
            </button>
        </div>

        <nav class="nav flex-column mt-2 flex-grow-1">
            <div class="sidebar-heading">Menu Utama</div>
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            @if(auth()->user()->isStaff())
                <a class="nav-link {{ request()->routeIs('orders.create') ? 'active' : '' }}" href="{{ route('orders.create') }}">
                    <i class="bi bi-plus-circle"></i> Order Baru
                </a>
                <a class="nav-link {{ request()->routeIs('orders.index', 'orders.show') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                    <i class="bi bi-basket"></i> Data Order Cucian
                </a>
                <a class="nav-link {{ request()->routeIs('customers.*') ? 'active' : '' }}" href="{{ route('customers.index') }}">
                    <i class="bi bi-people"></i> Data Pelanggan
                </a>
                <a class="nav-link {{ request()->routeIs('reports.*') ? 'active' : '' }}" href="{{ route('reports.index') }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Laporan Pendapatan
                </a>
            @else
                <a class="nav-link {{ request()->routeIs('orders.*') ? 'active' : '' }}" href="{{ route('orders.index') }}">
                    <i class="bi bi-receipt"></i> Riwayat & Lacak Cucian
                </a>
            @endif

            @if(auth()->user()->isAdmin())
                <div class="sidebar-heading">Administrasi</div>
                <a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">
                    <i class="bi bi-tags"></i> Paket & Layanan
                </a>
                <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">
                    <i class="bi bi-person-badge"></i> Manajemen Pengguna
                </a>
            @endif

            <div class="sidebar-heading">Akun</div>
            <a class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}" href="{{ route('profile.edit') }}">
                <i class="bi bi-person-gear"></i> Profil Saya
            </a>
            <a class="nav-link" href="{{ route('home') }}">
                <i class="bi bi-globe"></i> Halaman Depan
            </a>
        </nav>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2 mb-2">
                <div class="bg-primary bg-opacity-25 text-primary rounded-circle d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                    <i class="bi bi-person-fill"></i>
                </div>
                <div class="overflow-hidden">
                    <div class="text-white small fw-semibold text-truncate">{{ auth()->user()->name }}</div>
                    <span class="badge bg-info text-dark" style="font-size: 0.65rem;">{{ auth()->user()->roleLabel() }}</span>
                </div>
            </div>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm w-100">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="main-wrapper">
        <header class="topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <button class="btn btn-outline-secondary btn-sm d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list"></i>
                </button>
                <h5 class="mb-0 fw-bold text-dark">@yield('page_title', 'Dashboard')</h5>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="text-muted small d-none d-sm-inline">
                    <i class="bi bi-calendar3 me-1"></i>{{ now()->translatedFormat('d M Y') }}
                </span>
                <span class="badge bg-primary-subtle text-primary border border-primary-subtle">
                    {{ auth()->user()->roleLabel() }}
                </span>
            </div>
        </header>

        <main class="p-3 p-md-4 flex-grow-1">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <strong>Terjadi kesalahan input:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-white border-top py-2 px-4 text-center text-muted small">
            &copy; {{ date('Y') }} CleanWash Laundry &mdash; Tugas Projek Akhir Pemrograman Web 2
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function toggleSidebar() {
        document.getElementById('appSidebar').classList.toggle('show');
    }
</script>
@stack('scripts')
</body>
</html>

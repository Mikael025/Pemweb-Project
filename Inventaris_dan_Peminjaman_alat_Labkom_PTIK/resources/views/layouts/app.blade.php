<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Inventaris & Peminjaman Labkom PTIK')</title>
    <!-- Bootstrap 5.3.3 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8fafc;
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .card {
            border: none;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            border-radius: 0.75rem;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .btn-primary:hover {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        .table th {
            font-weight: 600;
            color: #475569;
            background-color: #f1f5f9 !important;
        }
        .badge {
            font-weight: 500;
            padding: 0.5em 0.75em;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark navbar-custom mb-4 sticky-top">
    <div class="container py-2">
        <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ auth()->check() ? route('inventaris.index') : url('/') }}">
            <i class="bi bi-cpu-fill text-indigo fs-4 text-warning"></i> Labkom PTIK
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            @auth
                <ul class="navbar-nav me-auto ms-lg-3 gap-1">
                    @can('inventaris.view')
                        <li class="nav-item">
                            <a class="nav-link px-3 rounded-2 {{ request()->routeIs('inventaris.*') ? 'active bg-white bg-opacity-10 fw-semibold text-white' : 'text-light' }}" href="{{ route('inventaris.index') }}">
                                <i class="bi bi-box-seam me-1"></i> Inventaris
                            </a>
                        </li>
                    @endcan
                    @can('kategori.view')
                        <li class="nav-item">
                            <a class="nav-link px-3 rounded-2 {{ request()->routeIs('kategori.*') ? 'active bg-white bg-opacity-10 fw-semibold text-white' : 'text-light' }}" href="{{ route('kategori.index') }}">
                                <i class="bi bi-tags me-1"></i> Kategori
                            </a>
                        </li>
                    @endcan
                    @can('lokasi.view')
                        <li class="nav-item">
                            <a class="nav-link px-3 rounded-2 {{ request()->routeIs('lokasi.*') ? 'active bg-white bg-opacity-10 fw-semibold text-white' : 'text-light' }}" href="{{ route('lokasi.index') }}">
                                <i class="bi bi-geo-alt me-1"></i> Lokasi (Lab)
                            </a>
                        </li>
                    @endcan
                    @can('peminjaman.view')
                        <li class="nav-item">
                            <a class="nav-link px-3 rounded-2 {{ request()->routeIs('peminjaman.*') ? 'active bg-white bg-opacity-10 fw-semibold text-white' : 'text-light' }}" href="{{ route('peminjaman.index') }}">
                                <i class="bi bi-journal-check me-1"></i> Peminjaman
                            </a>
                        </li>
                    @endcan
                    @can('surat_bebas_lab.view')
                        <li class="nav-item">
                            <a class="nav-link px-3 rounded-2 {{ request()->routeIs('surat-bebas-lab.*') ? 'active bg-white bg-opacity-10 fw-semibold text-white' : 'text-light' }}" href="{{ route('surat-bebas-lab.index') }}">
                                <i class="bi bi-file-earmark-text me-1"></i> Surat Bebas Lab
                            </a>
                        </li>
                    @endcan
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-light text-end d-none d-md-block">
                        <div class="small fw-semibold">{{ auth()->user()->name }}</div>
                        @if (auth()->user()->getRoleNames()->isNotEmpty())
                            <span class="badge bg-indigo bg-opacity-75 text-uppercase" style="font-size: 0.7rem; background-color: #6366f1;">
                                {{ auth()->user()->getRoleNames()->implode(', ') }}
                            </span>
                        @endif
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm px-3 rounded-pill">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                </div>
            @else
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link text-light px-3 rounded-2 {{ request()->routeIs('login') ? 'active bg-white bg-opacity-10 fw-semibold' : '' }}" href="{{ route('login') }}">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                        </a>
                    </li>
                </ul>
            @endauth
        </div>
    </div>
</nav>

<div class="container pb-5">
    {{-- Flash Messages & Validation Errors --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('warning') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
            <i class="bi bi-x-circle-fill me-2"></i> {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm border-0 rounded-3 mb-4" role="alert">
            <div class="fw-semibold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i> Terjadi kesalahan pada input:</div>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @yield('content')
</div>

<!-- Bootstrap 5.3.3 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

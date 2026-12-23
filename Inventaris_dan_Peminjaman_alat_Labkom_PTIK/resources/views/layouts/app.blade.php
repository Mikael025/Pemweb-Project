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
            background-image: radial-gradient(circle at 10% 0%, rgba(99, 102, 241, 0.08), transparent 40%),
                              radial-gradient(circle at 90% 10%, rgba(14, 165, 233, 0.07), transparent 35%);
            background-attachment: fixed;
            color: #1e293b;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
        }
        .navbar-custom {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .navbar-custom .nav-link {
            transition: background-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        }
        .navbar-custom .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.08);
            transform: translateY(-1px);
        }
        .card {
            border: none;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
            border-radius: 0.75rem;
            transition: transform 0.25s ease-in-out, box-shadow 0.25s ease-in-out;
            animation: fadeUp 0.5s ease both;
        }
        .card:hover {
            box-shadow: 0 12px 24px -8px rgba(30, 27, 75, 0.18), 0 4px 10px -4px rgba(30, 27, 75, 0.08);
        }
        .card-hover:hover {
            transform: translateY(-3px);
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
            padding: 1rem 1.25rem;
            border-top-left-radius: 0.75rem !important;
            border-top-right-radius: 0.75rem !important;
        }
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 1.5rem;
        }
        .page-header h4 {
            font-weight: 700;
            letter-spacing: -0.01em;
            color: #0f172a;
        }
        .btn {
            transition: transform 0.2s ease, box-shadow 0.2s ease, background-color 0.2s ease, color 0.2s ease;
            border-radius: 0.625rem;
        }
        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 14px -6px rgba(30, 27, 75, 0.35);
        }
        .btn:active {
            transform: translateY(0);
        }
        .btn-primary {
            background-color: #4f46e5;
            border-color: #4f46e5;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: #4338ca;
            border-color: #4338ca;
        }
        .form-control, .form-select {
            border-radius: 0.625rem;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .form-control:focus, .form-select:focus, .form-check-input:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.22rem rgba(99, 102, 241, 0.18);
        }
        .table {
            margin-bottom: 0;
        }
        .table th {
            font-weight: 600;
            color: #475569;
            background-color: #f1f5f9 !important;
            font-size: 0.8rem;
            letter-spacing: 0.03em;
            text-transform: uppercase;
            white-space: nowrap;
            padding: 0.85rem 1rem;
        }
        .table td {
            padding: 0.85rem 1rem;
            vertical-align: middle;
        }
        .table-hover > tbody > tr {
            transition: background-color 0.2s ease, box-shadow 0.2s ease;
        }
        .table-hover > tbody > tr:hover {
            background-color: rgba(99, 102, 241, 0.05);
        }
        .badge {
            font-weight: 500;
            padding: 0.5em 0.75em;
            border-radius: 999px;
        }
        /* Stat Summary Cards */
        .stat-card {
            position: relative;
            overflow: hidden;
            border-radius: 0.9rem;
            padding: 1.15rem 1.25rem;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
            transition: transform 0.25s ease-in-out, box-shadow 0.25s ease-in-out;
            animation: fadeUp 0.5s ease both;
            height: 100%;
        }
        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 26px -10px rgba(30, 27, 75, 0.25);
        }
        .stat-card::after {
            content: "";
            position: absolute;
            inset: auto -30px -30px auto;
            width: 110px;
            height: 110px;
            border-radius: 50%;
            background: rgba(99, 102, 241, 0.07);
            transition: transform 0.35s ease;
        }
        .stat-card:hover::after {
            transform: scale(1.35);
        }
        .stat-icon {
            width: 46px;
            height: 46px;
            border-radius: 0.8rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.35rem;
        }
        .stat-value {
            font-size: 1.6rem;
            font-weight: 700;
            line-height: 1.1;
            color: #0f172a;
        }
        .stat-label {
            font-size: 0.78rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            font-weight: 600;
        }
        /* Gallery */
        .gallery-item {
            overflow: hidden;
            border-radius: 0.75rem;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .gallery-item img {
            transition: transform 0.4s ease;
        }
        .gallery-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 24px -10px rgba(30, 27, 75, 0.35);
        }
        .gallery-item:hover img {
            transform: scale(1.07);
        }
        /* Animations */
        @keyframes fadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        @keyframes pulseSoft {
            0%, 100% { opacity: 1; }
            50% { opacity: 0.55; }
        }
        .animate-fade-up { animation: fadeUp 0.5s ease both; }
        .animate-delay-1 { animation-delay: 0.08s; }
        .animate-delay-2 { animation-delay: 0.16s; }
        .animate-delay-3 { animation-delay: 0.24s; }
        .animate-delay-4 { animation-delay: 0.32s; }
        .pulse-soft { animation: pulseSoft 2s ease-in-out infinite; }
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

<div class="container py-4 pb-5">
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

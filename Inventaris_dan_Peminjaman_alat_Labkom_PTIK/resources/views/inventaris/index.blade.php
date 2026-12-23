@extends('layouts.app')

@section('title', 'Daftar Inventaris')

@section('content')
@php
    $totalBarang = \App\Models\inventaris::count();
    $totalBaik = (int) \App\Models\inventaris::sum('qty_baik');
    $totalKurangBaik = (int) \App\Models\inventaris::sum('qty_kurang_baik');
    $totalRusak = (int) \App\Models\inventaris::sum('qty_rusak');
@endphp

<div class="page-header animate-fade-up">
    <div>
        <h4 class="mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Data Inventaris</h4>
        <p class="text-muted small mb-0">Kelola daftar alat, kondisi, dan ketersediaan barang Laboratorium Komputer PTIK.</p>
    </div>
    @can('inventaris.create')
        <a href="{{ route('inventaris.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Inventaris
        </a>
    @endcan
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-1">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Jenis Barang</div>
                    <div class="stat-value">{{ $totalBarang }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-boxes"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-2">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Stok Kondisi Baik</div>
                    <div class="stat-value text-success">{{ $totalBaik }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-shield-check"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Stok Kurang Baik</div>
                    <div class="stat-value text-warning">{{ $totalKurangBaik }}</div>
                </div>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-exclamation-triangle"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Stok Rusak</div>
                    <div class="stat-value text-danger">{{ $totalRusak }}</div>
                </div>
                <span class="stat-icon bg-danger bg-opacity-10 text-danger"><i class="bi bi-x-octagon"></i></span>
            </div>
        </div>
    </div>
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-4 animate-fade-up animate-delay-1">
    <div class="card-body">
        <form action="{{ route('inventaris.index') }}" method="GET" class="row g-3 align-items-center">
            <div class="col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Cari nama atau kode..." value="{{ request('search') }}">
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('category_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-lg-3">
                <select name="location_id" class="form-select">
                    <option value="">-- Semua Lokasi --</option>
                    @foreach ($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" {{ request('location_id') == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->lab }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-2 d-flex gap-2">
                <button type="submit" class="btn btn-primary flex-fill"><i class="bi bi-funnel me-1"></i>Filter</button>
                <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary" title="Reset filter"><i class="bi bi-arrow-counterclockwise"></i></a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card animate-fade-up animate-delay-2">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Barang Inventaris</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $inventaris->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th class="text-center">Baik</th>
                    <th class="text-center">Kurang Baik</th>
                    <th class="text-center">Rusak</th>
                    <th width="190">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventaris as $item)
                    <tr>
                        <td class="text-muted">{{ $inventaris->firstItem() + $loop->index }}</td>
                        <td><span class="badge bg-dark bg-opacity-10 text-dark">{{ $item->code ?? '-' }}</span></td>
                        <td class="fw-semibold">{{ $item->name }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td><i class="bi bi-geo-alt text-muted me-1"></i>{{ $item->location->lab ?? '-' }}</td>
                        <td class="text-center"><span class="badge bg-success">{{ $item->qty_baik }}</span></td>
                        <td class="text-center"><span class="badge bg-warning text-dark">{{ $item->qty_kurang_baik }}</span></td>
                        <td class="text-center"><span class="badge bg-danger">{{ $item->qty_rusak }}</span></td>
                        <td>
                            <a href="{{ route('inventaris.show', $item) }}" class="btn btn-sm btn-info text-white"><i class="bi bi-eye me-1"></i>Detail</a>
                            @can('inventaris.edit')
                                <a href="{{ route('inventaris.edit', $item) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                            @endcan
                            @can('inventaris.delete')
                                <form action="{{ route('inventaris.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada data inventaris.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $inventaris->links('pagination::bootstrap-5') }}
</div>
@endsection

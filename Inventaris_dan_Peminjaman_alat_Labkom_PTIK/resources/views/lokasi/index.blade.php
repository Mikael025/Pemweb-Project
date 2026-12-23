@extends('layouts.app')

@section('title', 'Daftar Lokasi')

@section('content')
@php
    $totalLokasi = \App\Models\lokasi::count();
    $totalBarang = \App\Models\inventaris::count();
    $totalKategori = \App\Models\kategori::count();
@endphp

<div class="page-header animate-fade-up">
    <div>
        <h4 class="mb-1"><i class="bi bi-geo-alt text-primary me-2"></i>Data Lokasi</h4>
        <p class="text-muted small mb-0">Kelola daftar ruangan laboratorium beserta keterangannya.</p>
    </div>
    @can('lokasi.create')
        <a href="{{ route('lokasi.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Lokasi
        </a>
    @endcan
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card animate-delay-1">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Lokasi</div>
                    <div class="stat-value">{{ $totalLokasi }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-building"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card animate-delay-2">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Barang</div>
                    <div class="stat-value text-success">{{ $totalBarang }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-box-seam"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card animate-delay-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Kategori</div>
                    <div class="stat-value text-info">{{ $totalKategori }}</div>
                </div>
                <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-tags"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card animate-fade-up animate-delay-1">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Lokasi Laboratorium</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $lokasis->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Lab</th>
                    <th>Keterangan</th>
                    @canany(['lokasi.edit', 'lokasi.delete'])
                        <th width="170">Aksi</th>
                    @endcanany
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasis as $lokasi)
                    <tr>
                        <td class="text-muted">{{ $lokasis->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold"><i class="bi bi-building text-primary me-1"></i>{{ $lokasi->lab }}</td>
                        <td class="text-muted">{{ $lokasi->keterangan ?? '-' }}</td>
                        @canany(['lokasi.edit', 'lokasi.delete'])
                            <td>
                                @can('lokasi.edit')
                                    <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                                @endcan
                                @can('lokasi.delete')
                                    <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash me-1"></i>Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        @endcanany
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->canAny(['lokasi.edit', 'lokasi.delete']) ? 4 : 3 }}" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada data lokasi.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $lokasis->links('pagination::bootstrap-5') }}
</div>
@endsection

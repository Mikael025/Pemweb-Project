@extends('layouts.app')

@section('title', 'Daftar Kategori')

@section('content')
@php
    $totalKategori = \App\Models\kategori::count();
    $totalBarang = \App\Models\inventaris::count();
    $totalLokasi = \App\Models\lokasi::count();
@endphp

<div class="page-header animate-fade-up">
    <div>
        <h4 class="mb-1"><i class="bi bi-tags text-primary me-2"></i>Data Kategori</h4>
        <p class="text-muted small mb-0">Kelompokkan alat inventaris berdasarkan jenis atau fungsinya.</p>
    </div>
    @can('kategori.create')
        <a href="{{ route('kategori.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
        </a>
    @endcan
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card animate-delay-1">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Kategori</div>
                    <div class="stat-value">{{ $totalKategori }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-tags"></i></span>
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
                    <div class="stat-label mb-1">Total Lokasi</div>
                    <div class="stat-value text-info">{{ $totalLokasi }}</div>
                </div>
                <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-geo-alt"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card animate-fade-up animate-delay-1">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Kategori Alat</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $kategoris->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    @canany(['kategori.edit', 'kategori.delete'])
                        <th width="170">Aksi</th>
                    @endcanany
                </tr>
            </thead>
            <tbody>
                @forelse ($kategoris as $kategori)
                    <tr>
                        <td class="text-muted">{{ $kategoris->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold"><i class="bi bi-tag text-primary me-1"></i>{{ $kategori->name }}</td>
                        <td class="text-muted">{{ $kategori->description ?? '-' }}</td>
                        @canany(['kategori.edit', 'kategori.delete'])
                            <td>
                                @can('kategori.edit')
                                    <a href="{{ route('kategori.edit', $kategori) }}" class="btn btn-sm btn-warning"><i class="bi bi-pencil-square me-1"></i>Edit</a>
                                @endcan
                                @can('kategori.delete')
                                    <form action="{{ route('kategori.destroy', $kategori) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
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
                        <td colspan="{{ auth()->user()?->canAny(['kategori.edit', 'kategori.delete']) ? 4 : 3 }}" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada data kategori.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $kategoris->links('pagination::bootstrap-5') }}
</div>
@endsection

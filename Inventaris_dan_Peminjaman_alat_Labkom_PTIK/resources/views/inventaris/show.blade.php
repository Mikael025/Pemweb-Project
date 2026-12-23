@extends('layouts.app')

@section('title', 'Detail Inventaris')

@section('content')
@php
    $totalUnit = $inventari->qty_baik + $inventari->qty_kurang_baik + $inventari->qty_rusak;
    $persenBaik = $totalUnit > 0 ? round(($inventari->qty_baik / $totalUnit) * 100) : 0;
    $persenKurang = $totalUnit > 0 ? round(($inventari->qty_kurang_baik / $totalUnit) * 100) : 0;
    $persenRusak = $totalUnit > 0 ? round(($inventari->qty_rusak / $totalUnit) * 100) : 0;
@endphp

<div class="page-header animate-fade-up">
    <div>
        <h4 class="mb-1"><i class="bi bi-box-seam text-primary me-2"></i>Detail Inventaris</h4>
        <p class="text-muted small mb-0">Rincian informasi barang, kondisi, dan galeri foto.</p>
    </div>
    <div class="d-flex gap-2">
        @can('inventaris.edit')
            <a href="{{ route('inventaris.edit', $inventari) }}" class="btn btn-warning px-3"><i class="bi bi-pencil-square me-1"></i>Edit</a>
        @endcan
        <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary px-3"><i class="bi bi-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card h-100 animate-fade-up animate-delay-1">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span><i class="bi bi-info-circle me-2 text-primary"></i>Informasi Barang</span>
                <span class="badge bg-primary bg-opacity-10 text-primary">{{ $inventari->code ?? 'Tanpa Kode' }}</span>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Nama Barang</div>
                            <div class="fw-bold fs-5">{{ $inventari->name }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Merek / Model</div>
                            <div class="fw-semibold">{{ $inventari->brand_model ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Kategori</div>
                            <div class="fw-semibold"><i class="bi bi-tag text-primary me-1"></i>{{ $inventari->category->name ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Tahun Pembelian</div>
                            <div class="fw-semibold"><i class="bi bi-calendar3 text-primary me-1"></i>{{ $inventari->purchase_year ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Lokasi (Lab)</div>
                            <div class="fw-semibold"><i class="bi bi-building text-primary me-1"></i>{{ $inventari->location->lab ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Lokasi Spesifik</div>
                            <div class="fw-semibold"><i class="bi bi-geo-alt text-primary me-1"></i>{{ $inventari->specific_location ?? '-' }}</div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="p-3 rounded-3 bg-light">
                            <div class="stat-label mb-1">Catatan</div>
                            <div>{{ $inventari->notes ?? '-' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card h-100 animate-fade-up animate-delay-2">
            <div class="card-header">
                <span><i class="bi bi-activity me-2 text-primary"></i>Ringkasan Kondisi</span>
            </div>
            <div class="card-body">
                <div class="text-center mb-4">
                    <div class="stat-label mb-1">Total Unit</div>
                    <div class="display-5 fw-bold text-primary">{{ $totalUnit }}</div>
                </div>

                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span class="text-success"><i class="bi bi-shield-check me-1"></i>Baik</span>
                        <span>{{ $inventari->qty_baik }} unit ({{ $persenBaik }}%)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success" style="width: {{ $persenBaik }}%;"></div>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span class="text-warning"><i class="bi bi-exclamation-triangle me-1"></i>Kurang Baik</span>
                        <span>{{ $inventari->qty_kurang_baik }} unit ({{ $persenKurang }}%)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-warning" style="width: {{ $persenKurang }}%;"></div>
                    </div>
                </div>
                <div class="mb-2">
                    <div class="d-flex justify-content-between small fw-semibold mb-1">
                        <span class="text-danger"><i class="bi bi-x-octagon me-1"></i>Rusak</span>
                        <span>{{ $inventari->qty_rusak }} unit ({{ $persenRusak }}%)</span>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger" style="width: {{ $persenRusak }}%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="card animate-fade-up animate-delay-3">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-images me-2 text-primary"></i>Galeri Foto Barang</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $inventari->fotos->count() }} foto</span>
    </div>
    <div class="card-body">
        @if ($inventari->fotos->count() > 0)
            <div class="row g-3">
                @foreach ($inventari->fotos as $foto)
                    <div class="col-sm-6 col-md-4 col-xl-3">
                        <div class="card gallery-item h-100">
                            <a href="{{ asset('storage/' . $foto->file_path) }}" target="_blank">
                                <img src="{{ asset('storage/' . $foto->file_path) }}" alt="Foto Barang" class="card-img-top" style="height: 190px; object-fit: cover;">
                            </a>
                            @if ($foto->caption)
                                <div class="card-body p-3">
                                    <p class="card-text small text-muted mb-0"><i class="bi bi-image me-1"></i>{{ $foto->caption }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="text-center text-muted py-4">
                <i class="bi bi-image fs-2 d-block mb-2 text-secondary"></i>
                Belum ada foto yang diunggah untuk inventaris ini.
            </div>
        @endif
    </div>
</div>
@endsection

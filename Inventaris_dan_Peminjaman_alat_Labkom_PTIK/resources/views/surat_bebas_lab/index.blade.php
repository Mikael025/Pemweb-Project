@extends('layouts.app')
@section('title', 'Daftar Surat Bebas Lab (BL-11)')

@section('content')
@php
    $totalSurat = \App\Models\SuratBebasLab::count();
    $suratTahunIni = \App\Models\SuratBebasLab::whereYear('tanggal_terbit', date('Y'))->count();
    $totalPetugas = \App\Models\SuratBebasLab::whereNotNull('diterbitkan_oleh')->distinct()->count('diterbitkan_oleh');
@endphp

<div class="page-header animate-fade-up">
    <div>
        <h4 class="mb-1"><i class="bi bi-file-earmark-text text-primary me-2"></i>Daftar Surat Bebas Lab (BL-11)</h4>
        <p class="text-muted small mb-0">Riwayat penerbitan surat keterangan bebas tanggungan alat laboratorium.</p>
    </div>
    @can('surat_bebas_lab.create')
        <a href="{{ route('surat-bebas-lab.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Buat Surat Baru
        </a>
    @endcan
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-4">
        <div class="stat-card animate-delay-1">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Surat Terbit</div>
                    <div class="stat-value">{{ $totalSurat }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-envelope-paper"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card animate-delay-2">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Terbit Tahun {{ date('Y') }}</div>
                    <div class="stat-value text-success">{{ $suratTahunIni }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-calendar2-check"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-4">
        <div class="stat-card animate-delay-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Petugas Penerbit</div>
                    <div class="stat-value text-info">{{ $totalPetugas }}</div>
                </div>
                <span class="stat-icon bg-info bg-opacity-10 text-info"><i class="bi bi-person-badge"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card mb-4 animate-fade-up animate-delay-1">
    <div class="card-body">
        <form action="{{ route('surat-bebas-lab.index') }}" method="GET" class="row g-3">
            <div class="col-md-10">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" value="{{ $search ?? '' }}" class="form-control border-start-0" placeholder="Cari berdasarkan nomor surat, nama mahasiswa, atau NIM...">
                </div>
            </div>
            <div class="col-md-2 d-grid">
                <button type="submit" class="btn btn-primary"><i class="bi bi-search me-1"></i>Cari</button>
            </div>
        </form>
    </div>
</div>

<div class="card animate-fade-up animate-delay-2">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2 text-primary"></i>Riwayat Surat Bebas Lab</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $surats->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th width="60">No</th>
                    <th>Nomor Surat</th>
                    <th>Nama Mahasiswa</th>
                    <th>NIM</th>
                    <th>Tanggal Terbit</th>
                    <th>Petugas</th>
                    <th width="220" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($surats as $item)
                    <tr>
                        <td class="text-muted">{{ $surats->firstItem() + $loop->index }}</td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary">{{ $item->nomor_surat }}</span></td>
                        <td class="fw-semibold">{{ $item->nama }}</td>
                        <td><span class="badge bg-dark bg-opacity-10 text-dark">{{ $item->nim }}</span></td>
                        <td><i class="bi bi-calendar-event text-muted me-1"></i>{{ $item->tanggal_terbit ? $item->tanggal_terbit->format('d/m/Y') : '-' }}</td>
                        <td><i class="bi bi-person-badge text-muted me-1"></i>{{ $item->penerbit->name ?? '-' }}</td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('surat-bebas-lab.cetak', $item) }}" class="btn btn-sm btn-info text-white" target="_blank" title="Preview / Cetak">
                                    <i class="bi bi-printer me-1"></i>Preview & Cetak
                                </a>
                                @hasanyrole('admin|teknisi')
                                    <form action="{{ route('surat-bebas-lab.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus data surat ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus"><i class="bi bi-trash me-1"></i>Hapus</button>
                                    </form>
                                @endhasanyrole
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada surat bebas lab yang dibuat.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if ($surats->hasPages())
        <div class="card-footer bg-white">
            {{ $surats->links() }}
        </div>
    @endif
</div>
@endsection

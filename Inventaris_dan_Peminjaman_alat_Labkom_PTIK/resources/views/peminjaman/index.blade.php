@extends('layouts.app')
@section('title', 'Daftar Peminjaman Alat')
@section('content')
@php
    $bisaProsesKembali = auth()->user()->hasAnyRole(['admin', 'teknisi', 'staff']);
    $totalPeminjaman = \App\Models\Peminjaman::count();
    $sedangDipinjamCount = \App\Models\Peminjaman::where('status', 'sedang_dipinjam')->count();
    $sebagianCount = \App\Models\Peminjaman::where('status', 'sebagian_dikembalikan')->count();
    $selesaiCount = \App\Models\Peminjaman::where('status', 'sudah_balik')->count();
@endphp

<div class="page-header animate-fade-up">
    <div>
        <h4 class="mb-1"><i class="bi bi-journal-check text-primary me-2"></i>Data Peminjaman Alat</h4>
        <p class="text-muted small mb-0">Pantau status pengajuan peminjaman dan proses pengembalian alat laboratorium.</p>
    </div>
    @can('peminjaman.create')
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Ajukan Peminjaman
        </a>
    @endcan
</div>

<div class="row g-3 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-1">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Peminjaman</div>
                    <div class="stat-value">{{ $totalPeminjaman }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-journal-bookmark"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-2">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Sedang Dipinjam</div>
                    <div class="stat-value text-primary">{{ $sedangDipinjamCount }}</div>
                </div>
                <span class="stat-icon bg-primary bg-opacity-10 text-primary"><i class="bi bi-arrow-repeat"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-3">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Sebagian Kembali</div>
                    <div class="stat-value text-warning">{{ $sebagianCount }}</div>
                </div>
                <span class="stat-icon bg-warning bg-opacity-10 text-warning"><i class="bi bi-hourglass-split"></i></span>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card animate-delay-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Sudah Dikembalikan</div>
                    <div class="stat-value text-success">{{ $selesaiCount }}</div>
                </div>
                <span class="stat-icon bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></span>
            </div>
        </div>
    </div>
</div>

<div class="card animate-fade-up animate-delay-1">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="bi bi-list-ul me-2 text-primary"></i>Daftar Transaksi Peminjaman</span>
        <span class="badge bg-primary bg-opacity-10 text-primary">{{ $peminjamans->total() }} data</span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Peminjam</th>
                    <th>Nama Alat</th>
                    <th>Jumlah</th>
                    <th>Tgl Pinjam</th>
                    <th>Tgl Kembali</th>
                    <th>Keperluan</th>
                    <th>Status</th>
                    @if ($bisaProsesKembali)
                        <th>Aksi</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjamans as $item)
                    @php
                        $status = strtolower(trim($item->status ?? ''));
                    @endphp
                    <tr>
                        <td class="text-muted">{{ $peminjamans->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold"><i class="bi bi-person-circle text-muted me-1"></i>{{ $item->user->name ?? '-' }}</td>
                        <td>
                            <ul class="mb-0 ps-3">
                                @forelse ($item->details as $detail)
                                    <li>{{ $detail->inventaris->name ?? '-' }}</li>
                                @empty
                                    <li>{{ $item->inventaris->name ?? '-' }}</li>
                                @endforelse
                            </ul>
                        </td>
                        <td>
                            <ul class="mb-0 list-unstyled d-flex flex-column gap-1">
                                @forelse ($item->details as $detail)
                                    <li><span class="badge bg-secondary">{{ $detail->jumlah }} unit</span></li>
                                @empty
                                    <li><span class="badge bg-secondary">{{ $item->jumlah }} unit</span></li>
                                @endforelse
                            </ul>
                        </td>
                        <td><i class="bi bi-calendar-event text-muted me-1"></i>{{ $item->tanggal_pinjam }}</td>
                        <td><i class="bi bi-calendar-check text-muted me-1"></i>{{ $item->tanggal_kembali }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>
                            @if ($status === 'sedang_dipinjam')
                                <span class="badge bg-primary"><i class="bi bi-arrow-repeat me-1"></i>Sedang Dipinjam</span>
                            @elseif ($status === 'sebagian_dikembalikan')
                                <span class="badge bg-warning text-dark"><i class="bi bi-hourglass-split me-1"></i>Sebagian Dikembalikan</span>
                            @elseif ($status === 'sudah_balik')
                                <span class="badge bg-success"><i class="bi bi-check2-circle me-1"></i>Dikembalikan</span>
                            @else
                                <span class="badge bg-dark">
                                    {{ $item->status === '' ? '(kosong)' : ($item->status ?? 'NULL') }}
                                </span>
                            @endif

                            @if ($item->tanggal_dikembalikan)
                                <div class="small text-muted mt-1">
                                    <i class="bi bi-clock-history me-1"></i>{{ $item->tanggal_dikembalikan->format('d/m/Y H:i') }}
                                </div>
                            @endif
                        </td>
                        @if ($bisaProsesKembali)
                            <td>
                                @if ($status !== 'sudah_balik')
                                    <a href="{{ route('peminjaman.form-kembalikan', $item) }}" class="btn btn-sm btn-success">
                                        <i class="bi bi-box-arrow-in-left me-1"></i>Proses Pengembalian
                                    </a>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary"><i class="bi bi-check-lg me-1"></i>Selesai</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $bisaProsesKembali ? 9 : 8 }}" class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                            Belum ada data pengajuan peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $peminjamans->links('pagination::bootstrap-5') }}
</div>
@endsection

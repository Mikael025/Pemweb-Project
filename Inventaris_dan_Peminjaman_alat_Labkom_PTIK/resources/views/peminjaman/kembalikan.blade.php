@extends('layouts.app')

@section('title', 'Proses Pengembalian Peminjaman')

@section('content')
<div class="card mb-4 animate-fade-up">
    <div class="card-header text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
        <h5 class="mb-0"><i class="bi bi-box-arrow-in-left me-2"></i>Proses Pengembalian Barang</h5>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <div class="col-md-6">
                <p class="mb-1"><strong>Peminjam:</strong> {{ $peminjaman->user->name ?? '-' }}</p>
                <p class="mb-1"><strong>Tanggal Pinjam:</strong> {{ $peminjaman->tanggal_pinjam }}</p>
                <p class="mb-1"><strong>Tanggal Kembali (Target):</strong> {{ $peminjaman->tanggal_kembali }}</p>
            </div>
            <div class="col-md-6">
                <p class="mb-1"><strong>Status Saat Ini:</strong>
                    @if ($peminjaman->status === 'sedang_dipinjam')
                        <span class="badge bg-primary">Sedang Dipinjam</span>
                    @elseif ($peminjaman->status === 'sebagian_dikembalikan')
                        <span class="badge bg-warning text-dark">Sebagian Dikembalikan</span>
                    @else
                        <span class="badge bg-secondary">Sudah Dikembalikan</span>
                    @endif
                </p>
                <p class="mb-1"><strong>Keperluan:</strong> {{ $peminjaman->keperluan }}</p>
            </div>
        </div>

        <form action="{{ route('peminjaman.kembalikan', $peminjaman) }}" method="POST">
            @csrf
            @method('PATCH')

            <h5 class="mb-3">Daftar Barang & Jumlah Pengembalian</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Alat</th>
                            <th width="120">Total Pinjam</th>
                            <th width="120">Sudah Kembali</th>
                            <th width="120">Sisa</th>
                            <th width="150">Jumlah Dikembalikan *</th>
                            <th width="180">Kondisi Terima</th>
                            <th>Catatan (Opsional)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman->details as $index => $detail)
                            @php
                                $sisa = $detail->jumlah - $detail->jumlah_dikembalikan;
                            @endphp
                            <tr>
                                <td>
                                    {{ $detail->inventaris->name ?? '-' }}
                                    <input type="hidden" name="returns[{{ $index }}][detail_id]" value="{{ $detail->id }}">
                                </td>
                                <td>{{ $detail->jumlah }} unit</td>
                                <td><span class="text-success fw-bold">{{ $detail->jumlah_dikembalikan }} unit</span></td>
                                <td><span class="text-danger fw-bold">{{ $sisa }} unit</span></td>
                                <td>
                                    <input type="number" name="returns[{{ $index }}][jumlah_kembali]"
                                           class="form-control" min="0" max="{{ $sisa }}" value="0" {{ $sisa <= 0 ? 'disabled' : '' }}>
                                </td>
                                <td>
                                    <select name="returns[{{ $index }}][kondisi_terima]" class="form-select" {{ $sisa <= 0 ? 'disabled' : '' }}>
                                        <option value="baik">Baik</option>
                                        <option value="kurang_baik">Kurang Baik</option>
                                        <option value="rusak">Rusak</option>
                                    </select>
                                </td>
                                <td>
                                    <input type="text" name="returns[{{ $index }}][catatan]" class="form-control" placeholder="Catatan kondisi" {{ $sisa <= 0 ? 'disabled' : '' }}>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-success">Simpan Pengembalian</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
</div>

{{-- Riwayat Event Log Pengembalian --}}
<div class="card animate-fade-up animate-delay-1">
    <div class="card-header">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2 text-primary"></i>Riwayat Event Log Pengembalian</h5>
    </div>
    <div class="card-body">
        @if ($peminjaman->returns->count() > 0)
            <div class="table-responsive">
                <table class="table table-striped table-bordered mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Waktu Pengembalian</th>
                            <th>Nama Alat</th>
                            <th>Jumlah</th>
                            <th>Kondisi Terima</th>
                            <th>Catatan</th>
                            <th>Diterima Oleh</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($peminjaman->returns as $ret)
                            <tr>
                                {{-- $ret->created_at bisa jadi string atau Carbon tergantung casting --}}
                                <td>{{ $ret->created_at ? (is_string($ret->created_at) ? $ret->created_at : $ret->created_at->format('d/m/Y H:i')) : '-' }}</td>
                                <td>{{ $ret->inventaris->name ?? '-' }}</td>
                                <td>{{ $ret->jumlah_dikembalikan }} unit</td>
                                <td>
                                    <span class="badge bg-{{ $ret->kondisi_terima === 'baik' ? 'success' : ($ret->kondisi_terima === 'kurang_baik' ? 'warning text-dark' : 'danger') }}">
                                        {{ ucfirst(str_replace('_', ' ', $ret->kondisi_terima)) }}
                                    </span>
                                </td>
                                <td>{{ $ret->catatan ?? '-' }}</td>
                                <td>{{ $ret->penerima->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted mb-0">Belum ada riwayat pengembalian yang dicatat.</p>
        @endif
    </div>
</div>
@endsection

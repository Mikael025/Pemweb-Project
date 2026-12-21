@extends('layouts.app')
@section('title', 'Daftar Peminjaman Alat')
@section('content')
@php
    $bisaProsesKembali = auth()->user()->hasAnyRole(['admin', 'teknisi', 'staff']);
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Peminjaman Alat</h4>
    @can('peminjaman.create')
        <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">+ Ajukan Peminjaman</a>
    @endcan
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0 align-middle">
            <thead class="table-light">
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
                        <td>{{ $peminjamans->firstItem() + $loop->index }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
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
                            <ul class="mb-0 list-unstyled">
                                @forelse ($item->details as $detail)
                                    <li><span class="badge bg-secondary">{{ $detail->jumlah }} unit</span></li>
                                @empty
                                    <li><span class="badge bg-secondary">{{ $item->jumlah }} unit</span></li>
                                @endforelse
                            </ul>
                        </td>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>{{ $item->tanggal_kembali }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>
                            @if ($status === 'sedang_dipinjam')
                                <span class="badge bg-primary">Sedang Dipinjam</span>
                            @elseif ($status === 'sudah_balik')
                                <span class="badge bg-secondary">Dikembalikan</span>
                            @else
                                <span class="badge bg-dark">
                                    {{ $item->status === '' ? '(kosong)' : ($item->status ?? 'NULL') }}
                                </span>
                            @endif

                            @if ($item->tanggal_dikembalikan)
                                <div class="small text-muted mt-1">
                                    {{ $item->tanggal_dikembalikan->format('d/m/Y H:i') }}
                                </div>
                            @endif
                        </td>
                        @if ($bisaProsesKembali)
                            <td>
                                @if ($status === 'sedang_dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $item) }}" method="POST"
                                          onsubmit="return confirm('Tandai barang ini sudah dikembalikan?');">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">
                                            Tandai Dikembalikan
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ $bisaProsesKembali ? 9 : 8 }}" class="text-center text-muted py-4">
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

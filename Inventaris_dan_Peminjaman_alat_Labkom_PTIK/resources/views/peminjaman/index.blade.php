@extends('layouts.app')

@section('title', 'Daftar Peminjaman Alat')

@section('content')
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
                    @hasanyrole('admin|teknisi')
                        <th width="160">Aksi</th>
                    @endhasanyrole
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjamans as $item)
                    <tr>
                        <td>{{ $peminjamans->firstItem() + $loop->index }}</td>
                        <td>{{ $item->user->name ?? '-' }}</td>
                        <td>{{ $item->inventaris->name ?? '-' }}</td>
                        <td>{{ $item->jumlah }}</td>
                        <td>{{ $item->tanggal_pinjam }}</td>
                        <td>{{ $item->tanggal_kembali }}</td>
                        <td>{{ $item->keperluan }}</td>
                        <td>
                            @if ($item->status === 'sedang_dipinjam')
                                <span class="badge bg-warning text-dark">Sedang Dipinjam</span>
                            @else
                                <span class="badge bg-success">Sudah Balik</span>
                            @endif
                        </td>
                        @hasanyrole('admin|teknisi')
                            <td>
                                @if ($item->status === 'sedang_dipinjam')
                                    <form action="{{ route('peminjaman.kembalikan', $item) }}" method="POST" onsubmit="return confirm('Tandai alat ini sudah dikembalikan?')">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-success">Sudah Balik</button>
                                    </form>
                                @else
                                    <span class="text-muted small">Selesai</span>
                                @endif
                            </td>
                        @endhasanyrole
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data pengajuan peminjaman.</td>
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

@extends('layouts.app')

@section('title', 'Daftar Lokasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Lokasi</h4>
    @can('lokasi.create')
        <a href="{{ route('lokasi.create') }}" class="btn btn-primary">+ Tambah Lokasi</a>
    @endcan
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Lab</th>
                    <th>Keterangan</th>
                    @canany(['lokasi.edit', 'lokasi.delete'])
                        <th width="150">Aksi</th>
                    @endcanany
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasis as $lokasi)
                    <tr>
                        <td>{{ $lokasis->firstItem() + $loop->index }}</td>
                        <td>{{ $lokasi->lab }}</td>
                        <td>{{ $lokasi->keterangan ?? '-' }}</td>
                        @canany(['lokasi.edit', 'lokasi.delete'])
                            <td>
                                @can('lokasi.edit')
                                    <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-sm btn-warning">Edit</a>
                                @endcan
                                @can('lokasi.delete')
                                    <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                @endcan
                            </td>
                        @endcanany
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ auth()->user()?->canAny(['lokasi.edit', 'lokasi.delete']) ? 4 : 3 }}" class="text-center text-muted py-4">Belum ada data lokasi.</td>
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

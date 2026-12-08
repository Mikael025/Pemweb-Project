@extends('layouts.app')

@section('title', 'Daftar Lokasi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Lokasi</h4>
    <a href="{{ route('lokasi.create') }}" class="btn btn-primary">+ Tambah Lokasi</a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Lab</th>
                    <th>Keterangan</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($lokasis as $lokasi)
                    <tr>
                        <td>{{ $lokasis->firstItem() + $loop->index }}</td>
                        <td>{{ $lokasi->lab }}</td>
                        <td>{{ $lokasi->keterangan ?? '-' }}</td>
                        <td>
                            <a href="{{ route('lokasi.edit', $lokasi) }}" class="btn btn-sm btn-warning">Edit</a>
                            <form action="{{ route('lokasi.destroy', $lokasi) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus lokasi ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">Belum ada data lokasi.</td>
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

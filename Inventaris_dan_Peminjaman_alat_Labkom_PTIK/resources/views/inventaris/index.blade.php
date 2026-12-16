@extends('layouts.app')

@section('title', 'Daftar Inventaris')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">Data Inventaris</h4>
    @can('inventaris.create')
        <a href="{{ route('inventaris.create') }}" class="btn btn-primary">+ Tambah Inventaris</a>
    @endcan
</div>

{{-- Filter & Pencarian --}}
<div class="card mb-3">
    <div class="card-body">
        <form action="{{ route('inventaris.index') }}" method="GET" class="row g-2">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control" placeholder="Cari nama atau kode..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="category_id" class="form-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($kategoris as $kategori)
                        <option value="{{ $kategori->id }}" {{ request('category_id') == $kategori->id ? 'selected' : '' }}>
                            {{ $kategori->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="location_id" class="form-select">
                    <option value="">-- Semua Lokasi --</option>
                    @foreach ($lokasis as $lokasi)
                        <option value="{{ $lokasi->id }}" {{ request('location_id') == $lokasi->id ? 'selected' : '' }}>
                            {{ $lokasi->lab }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-secondary w-100">Filter</button>
                <a href="{{ route('inventaris.index') }}" class="btn btn-outline-secondary">Reset</a>
            </div>
        </form>
    </div>
</div>

{{-- Tabel Data --}}
<div class="card">
    <div class="table-responsive">
        <table class="table table-bordered table-striped mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Kode</th>
                    <th>Nama Alat</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Baik</th>
                    <th>Kurang Baik</th>
                    <th>Rusak</th>
                    <th width="180">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($inventaris as $item)
                    <tr>
                        <td>{{ $inventaris->firstItem() + $loop->index }}</td>
                        <td>{{ $item->code ?? '-' }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->category->name ?? '-' }}</td>
                        <td>{{ $item->location->lab ?? '-' }}</td>
                        <td><span class="badge bg-success">{{ $item->qty_baik }}</span></td>
                        <td><span class="badge bg-warning text-dark">{{ $item->qty_kurang_baik }}</span></td>
                        <td><span class="badge bg-danger">{{ $item->qty_rusak }}</span></td>
                        <td>
                            <a href="{{ route('inventaris.show', $item) }}" class="btn btn-sm btn-info text-white">Detail</a>
                            @can('inventaris.edit')
                                <a href="{{ route('inventaris.edit', $item) }}" class="btn btn-sm btn-warning">Edit</a>
                            @endcan
                            @can('inventaris.delete')
                                <form action="{{ route('inventaris.destroy', $item) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">Belum ada data inventaris.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">
    {{ $inventaris->links('pagination::bootstrap-5') }}
</div>
@endsection

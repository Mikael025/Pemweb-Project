@extends('layouts.app')

@section('title', 'Detail Inventaris')

@section('content')
<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span>Detail Inventaris: {{ $inventari->name }}</span>
        @can('inventaris.edit')
            <a href="{{ route('inventaris.edit', $inventari) }}" class="btn btn-sm btn-warning">Edit</a>
        @endcan
    </div>
    <div class="card-body">
        <table class="table table-bordered mb-0">
            <tr><th width="220">Kode</th><td>{{ $inventari->code ?? '-' }}</td></tr>
            <tr><th>Nama Barang</th><td>{{ $inventari->name }}</td></tr>
            <tr><th>Kategori</th><td>{{ $inventari->category->name ?? '-' }}</td></tr>
            <tr><th>Lokasi (Lab)</th><td>{{ $inventari->location->lab ?? '-' }}</td></tr>
            <tr><th>Lokasi Spesifik</th><td>{{ $inventari->specific_location ?? '-' }}</td></tr>
            <tr><th>Merek / Model</th><td>{{ $inventari->brand_model ?? '-' }}</td></tr>
            <tr><th>Tahun Pembelian</th><td>{{ $inventari->purchase_year ?? '-' }}</td></tr>
            <tr>
                <th>Kondisi & Jumlah</th>
                <td>
                    <span class="badge bg-success">Baik: {{ $inventari->qty_baik }}</span>
                    <span class="badge bg-warning text-dark">Kurang Baik: {{ $inventari->qty_kurang_baik }}</span>
                    <span class="badge bg-danger">Rusak: {{ $inventari->qty_rusak }}</span>
                </td>
            </tr>
            <tr><th>Catatan</th><td>{{ $inventari->notes ?? '-' }}</td></tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
</div>
@endsection

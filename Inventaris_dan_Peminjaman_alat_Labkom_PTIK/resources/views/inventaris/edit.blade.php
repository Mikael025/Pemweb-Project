@extends('layouts.app')

@section('title', 'Edit Inventaris')

@section('content')
<div class="card">
    <div class="card-header">Edit Data Inventaris</div>
    <div class="card-body">
        <form action="{{ route('inventaris.update', $inventari) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Kategori *</label>
                    <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach ($kategoris as $kategori)
                            <option value="{{ $kategori->id }}" {{ old('category_id', $inventari->category_id) == $kategori->id ? 'selected' : '' }}>
                                {{ $kategori->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Lokasi (Lab) *</label>
                    <select name="location_id" class="form-select @error('location_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Lokasi --</option>
                        @foreach ($lokasis as $lokasi)
                            <option value="{{ $lokasi->id }}" {{ old('location_id', $inventari->location_id) == $lokasi->id ? 'selected' : '' }}>
                                {{ $lokasi->lab }}
                            </option>
                        @endforeach
                    </select>
                    @error('location_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Kode Barang</label>
                    <input type="text" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $inventari->code) }}">
                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Nama Barang *</label>
                    <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $inventari->name) }}" required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label class="form-label">Merek / Model</label>
                    <input type="text" name="brand_model" class="form-control @error('brand_model') is-invalid @enderror" value="{{ old('brand_model', $inventari->brand_model) }}">
                    @error('brand_model')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Tahun Pembelian</label>
                    <input type="number" name="purchase_year" class="form-control @error('purchase_year') is-invalid @enderror" value="{{ old('purchase_year', $inventari->purchase_year) }}" min="1990" max="{{ date('Y') }}">
                    @error('purchase_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Baik *</label>
                    <input type="number" name="qty_baik" class="form-control @error('qty_baik') is-invalid @enderror" value="{{ old('qty_baik', $inventari->qty_baik) }}" min="0" required>
                    @error('qty_baik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Kurang Baik *</label>
                    <input type="number" name="qty_kurang_baik" class="form-control @error('qty_kurang_baik') is-invalid @enderror" value="{{ old('qty_kurang_baik', $inventari->qty_kurang_baik) }}" min="0" required>
                    @error('qty_kurang_baik')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-3">
                    <label class="form-label">Jumlah Rusak *</label>
                    <input type="number" name="qty_rusak" class="form-control @error('qty_rusak') is-invalid @enderror" value="{{ old('qty_rusak', $inventari->qty_rusak) }}" min="0" required>
                    @error('qty_rusak')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Lokasi Spesifik</label>
                    <input type="text" name="specific_location" class="form-control @error('specific_location') is-invalid @enderror" value="{{ old('specific_location', $inventari->specific_location) }}">
                    @error('specific_location')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-12">
                    <label class="form-label">Catatan</label>
                    <textarea name="notes" rows="3" class="form-control @error('notes') is-invalid @enderror">{{ old('notes', $inventari->notes) }}</textarea>
                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

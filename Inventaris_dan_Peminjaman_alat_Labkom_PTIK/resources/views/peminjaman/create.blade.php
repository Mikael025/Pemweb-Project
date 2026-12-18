@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Alat')

@section('content')
<div class="card">
    <div class="card-header">Form Pengajuan Peminjaman Alat</div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-8">
                    <label for="inventaris_id" class="form-label">Pilih Alat Inventaris *</label>
                    <select name="inventaris_id" id="inventaris_id" class="form-select @error('inventaris_id') is-invalid @enderror">
                        <option value="">-- Pilih Alat yang Tersedia --</option>
                        @foreach ($inventaris as $alat)
                            <option value="{{ $alat->id }}" {{ old('inventaris_id') == $alat->id ? 'selected' : '' }}>
                                {{ $alat->code ? '[' . $alat->code . '] ' : '' }}{{ $alat->name }}
                                (Total Layak: {{ $alat->total_layak }}, Sedang Dipinjam: {{ $alat->sedang_dipinjam }}, Sisa: {{ $alat->sisa_tersedia }} unit)
                            </option>
                        @endforeach
                    </select>
                    @error('inventaris_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="jumlah" class="form-label">Jumlah Pinjam *</label>
                    <input type="number" name="jumlah" id="jumlah" min="1"
                           class="form-control @error('jumlah') is-invalid @enderror"
                           value="{{ old('jumlah', 1) }}">
                    @error('jumlah')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam *</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                           class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}">
                    @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali *</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror"
                           value="{{ old('tanggal_kembali') }}">
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="keperluan" class="form-label">Keperluan Peminjaman *</label>
                    <textarea name="keperluan" id="keperluan" rows="3"
                              class="form-control @error('keperluan') is-invalid @enderror"
                              placeholder="Contoh: Praktikum Jaringan Komputer di Lab 1">{{ old('keperluan') }}</textarea>
                    @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mt-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

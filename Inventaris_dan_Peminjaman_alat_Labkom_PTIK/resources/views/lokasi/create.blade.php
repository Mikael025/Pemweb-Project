@extends('layouts.app')

@section('title', 'Tambah Lokasi')

@section('content')
<div class="card animate-fade-up">
    <div class="card-header">Tambah Lokasi</div>
    <div class="card-body">
        <form action="{{ route('lokasi.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label">Nama Lab *</label>
                <input type="text" name="lab" class="form-control @error('lab') is-invalid @enderror" value="{{ old('lab') }}" required>
                @error('lab')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan') }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

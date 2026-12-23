@extends('layouts.app')

@section('title', 'Edit Lokasi')

@section('content')
<div class="card animate-fade-up">
    <div class="card-header">Edit Lokasi</div>
    <div class="card-body">
        <form action="{{ route('lokasi.update', $lokasi) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Lab *</label>
                <input type="text" name="lab" class="form-control @error('lab') is-invalid @enderror" value="{{ old('lab', $lokasi->lab) }}" required>
                @error('lab')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Keterangan</label>
                <textarea name="keterangan" rows="3" class="form-control @error('keterangan') is-invalid @enderror">{{ old('keterangan', $lokasi->keterangan) }}</textarea>
                @error('keterangan')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('lokasi.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection

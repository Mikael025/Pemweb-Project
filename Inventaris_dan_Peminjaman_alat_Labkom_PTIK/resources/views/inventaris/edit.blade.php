@extends('layouts.app')

@section('title', 'Edit Inventaris')

@section('content')
<div class="card animate-fade-up">
    <div class="card-header">Edit Data Inventaris</div>
    <div class="card-body">
        <form action="{{ route('inventaris.update', $inventari) }}" method="POST" enctype="multipart/form-data">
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

                <hr class="my-3">
                <div class="col-12">
                    <h5 class="mb-3">Foto Barang Saat Ini</h5>
                    @if ($inventari->fotos->count() > 0)
                        <div class="row g-2 mb-3">
                            @foreach ($inventari->fotos as $foto)
                                <div class="col-md-3 text-center border p-2 rounded">
                                    <img src="{{ asset('storage/' . $foto->file_path) }}" alt="Foto" class="img-fluid rounded mb-2" style="max-height: 120px; object-fit: cover;">
                                    <p class="small text-muted mb-1">{{ $foto->caption ?? '(Tanpa Keterangan)' }}</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="delete_fotos[]" value="{{ $foto->id }}" id="del_foto_{{ $foto->id }}">
                                        <label class="form-check-label text-danger small" for="del_foto_{{ $foto->id }}">Hapus foto ini</label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small">Belum ada foto yang diunggah untuk barang ini.</p>
                    @endif

                    <h5 class="mb-3 mt-4">Tambah Foto Baru & Keterangan (Opsional)</h5>
                    <div id="foto-wrapper" class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">File Foto</label>
                            <input type="file" name="fotos[]" class="form-control @error('fotos.*') is-invalid @enderror" accept="image/*">
                            @error('fotos.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Keterangan Foto (Opsional)</label>
                            <input type="text" name="captions[]" class="form-control @error('captions.*') is-invalid @enderror" placeholder="Contoh: Tampak samping">
                            @error('captions.*')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" id="btn-tambah-foto">+ Tambah Foto Lain</button>
                </div>
            </div>

            <div class="mt-3">
                <button type="submit" class="btn btn-primary">Perbarui</button>
                <a href="{{ route('inventaris.index') }}" class="btn btn-secondary">Batal</a>
            </div>
        </form>

        <script>
            document.getElementById('btn-tambah-foto').addEventListener('click', function () {
                let wrapper = document.getElementById('foto-wrapper');
                let divFoto = document.createElement('div');
                divFoto.className = 'col-md-6 mt-2';
                divFoto.innerHTML = '<label class="form-label">File Foto Lain</label><input type="file" name="fotos[]" class="form-control" accept="image/*">';
                let divCaption = document.createElement('div');
                divCaption.className = 'col-md-6 mt-2';
                divCaption.innerHTML = '<label class="form-label">Keterangan Foto (Opsional)</label><input type="text" name="captions[]" class="form-control" placeholder="Contoh: Tampak belakang">';
                wrapper.appendChild(divFoto);
                wrapper.appendChild(divCaption);
            });
        </script>
    </div>
</div>
@endsection

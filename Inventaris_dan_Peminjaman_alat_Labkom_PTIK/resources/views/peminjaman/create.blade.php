@extends('layouts.app')

@section('title', 'Ajukan Peminjaman Multi-Alat')

@section('content')
<div class="card animate-fade-up">
    <div class="card-header">Form Pengajuan Peminjaman Multi-Alat</div>
    <div class="card-body">
        <form action="{{ route('peminjaman.store') }}" method="POST" id="form-peminjaman">
            @csrf

            <h5 class="mb-3">Daftar Alat yang Dipinjam</h5>
            <div id="items-container">
                @php
                    $oldItems = old('items', [[]]);
                @endphp
                @foreach ($oldItems as $index => $oldItem)
                    <div class="row g-2 align-items-end item-row mb-2">
                        <div class="col-md-7">
                            <label class="form-label">Pilih Alat Inventaris *</label>
                            <select name="items[{{ $index }}][inventaris_id]" class="form-select @error("items.{$index}.inventaris_id") is-invalid @enderror" required>
                                <option value="">-- Pilih Alat yang Tersedia --</option>
                                @foreach ($inventaris as $alat)
                                    <option value="{{ $alat->id }}" {{ (isset($oldItem['inventaris_id']) && $oldItem['inventaris_id'] == $alat->id) ? 'selected' : '' }}>
                                        {{ $alat->code ? '[' . $alat->code . '] ' : '' }}{{ $alat->name }}
                                        (Sisa Tersedia: {{ $alat->sisa_tersedia }} unit)
                                    </option>
                                @endforeach
                            </select>
                            @error("items.{$index}.inventaris_id")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Jumlah Pinjam *</label>
                            <input type="number" name="items[{{ $index }}][jumlah]" min="1"
                                   class="form-control @error("items.{$index}.jumlah") is-invalid @enderror"
                                   value="{{ $oldItem['jumlah'] ?? 1 }}" required>
                            @error("items.{$index}.jumlah")
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-2">
                            <button type="button" class="btn btn-danger btn-hapus-baris w-100" {{ count($oldItems) <= 1 ? 'disabled' : '' }}>Hapus</button>
                        </div>
                    </div>
                @endforeach
            </div>

            <button type="button" class="btn btn-sm btn-outline-primary mb-4" id="btn-tambah-alat">+ Tambah Alat Lain</button>

            <div class="row g-3">
                <div class="col-md-6">
                    <label for="tanggal_pinjam" class="form-label">Tanggal Pinjam *</label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam"
                           class="form-control @error('tanggal_pinjam') is-invalid @enderror"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    @error('tanggal_pinjam')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="tanggal_kembali" class="form-label">Tanggal Kembali *</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror"
                           value="{{ old('tanggal_kembali') }}" required>
                    @error('tanggal_kembali')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="keperluan" class="form-label">Keperluan Peminjaman *</label>
                    <textarea name="keperluan" id="keperluan" rows="3"
                              class="form-control @error('keperluan') is-invalid @enderror"
                              placeholder="Contoh: Praktikum Jaringan Komputer di Lab 1" required>{{ old('keperluan') }}</textarea>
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

<template id="template-item-row">
    <div class="row g-2 align-items-end item-row mb-2">
        <div class="col-md-7">
            <label class="form-label">Pilih Alat Inventaris *</label>
            <select name="items[INDEX][inventaris_id]" class="form-select" required>
                <option value="">-- Pilih Alat yang Tersedia --</option>
                @foreach ($inventaris as $alat)
                    <option value="{{ $alat->id }}">
                        {{ $alat->code ? '[' . $alat->code . '] ' : '' }}{{ $alat->name }}
                        (Sisa Tersedia: {{ $alat->sisa_tersedia }} unit)
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label">Jumlah Pinjam *</label>
            <input type="number" name="items[INDEX][jumlah]" min="1" value="1" class="form-control" required>
        </div>
        <div class="col-md-2">
            <button type="button" class="btn btn-danger btn-hapus-baris w-100">Hapus</button>
        </div>
    </div>
</template>

<script>
    let rowIndex = {{ count($oldItems) }};

    document.getElementById('btn-tambah-alat').addEventListener('click', function () {
        let template = document.getElementById('template-item-row').innerHTML;
        template = template.replace(/INDEX/g, rowIndex);
        document.getElementById('items-container').insertAdjacentHTML('beforeend', template);
        rowIndex++;
        updateHapusButtons();
    });

    document.getElementById('items-container').addEventListener('click', function (e) {
        if (e.target && e.target.classList.contains('btn-hapus-baris')) {
            let rows = document.querySelectorAll('.item-row');
            if (rows.length > 1) {
                e.target.closest('.item-row').remove();
                updateHapusButtons();
            } else {
                alert('Minimal harus ada 1 alat yang dipilih.');
            }
        }
    });

    function updateHapusButtons() {
        let rows = document.querySelectorAll('.item-row');
        rows.forEach(row => {
            let btn = row.querySelector('.btn-hapus-baris');
            if (rows.length <= 1) {
                btn.setAttribute('disabled', 'disabled');
            } else {
                btn.removeAttribute('disabled');
            }
        });
    }
</script>
@endsection

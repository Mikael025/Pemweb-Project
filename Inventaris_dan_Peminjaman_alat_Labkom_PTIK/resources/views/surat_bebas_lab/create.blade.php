@extends('layouts.app')
@section('title', 'Buat Surat Bebas Lab (BL-11)')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-1">Buat Surat Bebas Lab (BL-11)</h4>
                <p class="text-muted small mb-0">Masukkan data mahasiswa dan pastikan secara manual tidak ada tanggungan alat.</p>
            </div>
            <a href="{{ route('surat-bebas-lab.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
        </div>

        <div class="alert alert-info shadow-sm mb-4">
            <strong>Catatan Petugas:</strong> Sebelum menerbitkan surat ini, pastikan Anda telah memeriksa catatan/riwayat peminjaman untuk memastikan mahasiswa yang bersangkutan sudah mengembalikan seluruh alat laboratorium.
        </div>

        <div class="card animate-fade-up animate-delay-1">
            <div class="card-body">
                <form action="{{ route('surat-bebas-lab.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nama" class="form-label fw-bold">Nama Mahasiswa <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" value="{{ old('nama') }}" class="form-control" placeholder="Contoh: Ahmad Fauzi" required>
                    </div>

                    <div class="mb-3">
                        <label for="nim" class="form-label fw-bold">NIM <span class="text-danger">*</span></label>
                        <input type="text" name="nim" id="nim" value="{{ old('nim') }}" class="form-control" placeholder="Contoh: 2101010001" required>
                    </div>

                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-bold">Alamat <span class="text-danger">*</span></label>
                        <textarea name="alamat" id="alamat" rows="3" class="form-control" placeholder="Contoh: Jl. Melati No. 10, Padang" required>{{ old('alamat') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="catatan" class="form-label fw-bold">Catatan Tambahan (Opsional)</label>
                        <textarea name="catatan" id="catatan" rows="2" class="form-control" placeholder="Contoh: Untuk keperluan syarat pendaftaran sidang skripsi...">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Generate & Preview Surat Bebas Lab
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

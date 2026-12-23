@extends('layouts.app')

@section('title', 'Masuk - Inventaris Labkom PTIK')

@section('content')
<div class="row justify-content-center align-items-center" style="min-height: 72vh;">
    <div class="col-md-6 col-lg-5">
        <div class="card animate-fade-up overflow-hidden">
            <div class="card-header border-0 text-white py-4 text-center" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%);">
                <div class="mb-2">
                    <span class="d-inline-flex align-items-center justify-content-center rounded-circle bg-white bg-opacity-10" style="width: 56px; height: 56px;">
                        <i class="bi bi-cpu-fill fs-3 text-warning"></i>
                    </span>
                </div>
                <h5 class="mb-1 fw-bold">Masuk Sistem Labkom PTIK</h5>
                <p class="small mb-0 text-white-50">Inventaris &amp; Peminjaman Alat Laboratorium</p>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('login.attempt') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-envelope text-muted"></i></span>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                class="form-control @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="nama@labkom.test"
                                required
                                autofocus
                            >
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Kata Sandi <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-lock text-muted"></i></span>
                            <input
                                type="password"
                                id="password"
                                name="password"
                                class="form-control @error('password') is-invalid @enderror"
                                placeholder="Masukkan kata sandi"
                                required
                            >
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4 form-check">
                        <input type="checkbox" class="form-check-input" id="remember" name="remember" value="1">
                        <label class="form-check-label text-muted small" for="remember">Ingat saya</label>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

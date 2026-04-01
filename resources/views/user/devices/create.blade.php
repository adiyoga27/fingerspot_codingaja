@extends('layouts.app')

@section('title', 'Tambah Serial Number Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center">
                    <a href="{{ route('user.devices.index') }}" class="btn btn-sm btn-light border me-3"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <h5 class="mb-0 fw-bold">Registrasi Mesin Baru</h5>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="alert alert-info bg-info-subtle text-info-emphasis border-info-subtle rounded-3 mb-4 d-flex align-items-start">
                    <i class="bi bi-info-circle-fill fs-4 me-3 mt-1"></i>
                    <div>
                        <strong>Petunjuk:</strong>
                        <p class="mb-0 mt-1 small">Pastikan mesin Fingerspot Revo Anda sudah terkoneksi ke internet. Serial Number (Cloud ID) dapat dilihat pada menu pengaturan / info mesin absensi Anda. Contoh: <code>C123456789</code>.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.devices.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="name" class="form-label fw-medium"><i class="bi bi-tag me-1 text-secondary"></i> Nama Alias Mesin <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Mesin Kantor Pusat" required autofocus>
                        <div class="form-text">Nama panggilan untuk memudahkan Anda mengenali mesin ini.</div>
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="cloud_id" class="form-label fw-medium"><i class="bi bi-hash me-1 text-secondary"></i> Cloud ID / Serial Number <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg text-uppercase @error('cloud_id') is-invalid @enderror" id="cloud_id" name="cloud_id" value="{{ old('cloud_id') }}" placeholder="Contoh: C18K202111" required>
                        @error('cloud_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-medium">
                            <i class="bi bi-save me-2"></i> Simpan & Daftarkan Mesin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

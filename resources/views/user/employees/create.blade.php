@extends('layouts.app')

@section('title', 'Tambah Pegawai Baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center">
                    <a href="{{ route('user.employees.index') }}" class="btn btn-sm btn-light border me-3"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <h5 class="mb-0 fw-bold">Registrasi Pegawai ke Database & Cloud API</h5>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="alert alert-warning bg-warning-subtle border-warning-subtle text-warning-emphasis d-flex align-items-start mb-4">
                    <i class="bi bi-exclamation-triangle-fill fs-4 me-3 mt-1"></i>
                    <div>
                        <strong>Catatan Penting:</strong>
                        <p class="mb-0 small">Menyimpan data di sini akan mendaftarkan pegawai baru ke mesin cloud (menggunakan API <code>set_userinfo</code>). Namun, pegawai tetap perlu mendaftarkan sidik jari/wajah fisik di mesin absensi, atau bisa menginisiasi pendaftaran jari via API Tester (<code>reg_online</code>).</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.employees.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="device_id" class="form-label fw-medium"><i class="bi bi-hdd-network me-1 text-secondary"></i> Pilih Mesin Tujuan <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg @error('device_id') is-invalid @enderror" id="device_id" name="device_id" required autofocus>
                            <option value="">-- Pilih Mesin Lokasi Kerja --</option>
                            @foreach($devices as $device)
                                <option value="{{ $device->id }}" {{ old('device_id') == $device->id ? 'selected' : '' }}>{{ $device->name }} (SN: {{ $device->cloud_id }})</option>
                            @endforeach
                        </select>
                        @error('device_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="pin" class="form-label fw-medium"><i class="bi bi-hash me-1 text-secondary"></i> PIN Pegawai <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('pin') is-invalid @enderror" id="pin" name="pin" value="{{ old('pin') }}" placeholder="Contoh: 123" required>
                            <div class="form-text">Maksimal 14 digit angka. Harus unik per mesin.</div>
                            @error('pin')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-medium"><i class="bi bi-person me-1 text-secondary"></i> Nama Pegawai <span class="text-danger">*</span></label>
                            <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Contoh: Budi Santoso" required maxlength="255">
                            <div class="form-text">Maksimal 25-50 karakter (Tergantung versi firmware)</div>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="privilege" class="form-label fw-medium"><i class="bi bi-shield-lock me-1 text-secondary"></i> Hak Akses Mesin</label>
                        <select class="form-select form-select-lg @error('privilege') is-invalid @enderror" id="privilege" name="privilege">
                            <option value="0" {{ old('privilege') == '0' ? 'selected' : '' }}>Manusia / Pegawai Biasa (0)</option>
                            <option value="14" {{ old('privilege') == '14' ? 'selected' : '' }}>Super Admin / Administrator Mesin (14)</option>
                        </select>
                        <div class="form-text">Administrator mesin dapat mengakses menu setting fisik di mesin secara langsung.</div>
                        @error('privilege')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-medium shadow-sm">
                            <i class="bi bi-save me-2"></i> Daftarkan Pegawai ke Mesin
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

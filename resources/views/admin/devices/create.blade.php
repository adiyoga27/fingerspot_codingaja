@extends('layouts.admin')

@section('title', 'Daftarkan SN Manual')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom-secondary d-flex align-items-center">
                <a href="{{ route('admin.devices.index') }}" class="btn btn-sm btn-light border me-3"><i class="bi bi-arrow-left"></i> Kembali</a>
                <h5 class="mb-0 fw-bold">Tambah Device Baru</h5>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('admin.devices.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="user_id" class="form-label fw-medium">Pilih Pemilik (Klien)</label>
                        <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror" required>
                            <option value="">-- Assign ke User --</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>{{ $user->name }} ({{ $user->email }})</option>
                            @endforeach
                        </select>
                        <div class="form-text">User ini yang dapat mengelola device di halaman user dashboard mereka.</div>
                        @error('user_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    
                    <hr class="border-secondary opacity-25 my-4">

                    <div class="row g-3 mb-3">
                        <div class="col-12 col-md-6">
                            <label for="cloud_id" class="form-label fw-medium">Cloud ID / Serial Number</label>
                            <input type="text" class="form-control font-monospace @error('cloud_id') is-invalid @enderror" id="cloud_id" name="cloud_id" value="{{ old('cloud_id') }}" placeholder="C123..." required>
                            @error('cloud_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-12 col-md-6">
                            <label for="name" class="form-label fw-medium">Nama Alias Mesin</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" placeholder="Kantor Cabang A" required>
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="expired_at" class="form-label fw-medium text-warning text-opacity-75"><i class="bi bi-shield-check me-1"></i> Masa Aktif Awal (Bypass)</label>
                        <input type="date" class="form-control border-warning bg-warning bg-opacity-10 @error('expired_at') is-invalid @enderror" id="expired_at" name="expired_at" value="{{ old('expired_at', date('Y-m-d', strtotime('+1 month'))) }}">
                        <div class="form-text text-muted">Aksi ini otomatis mengaktifkan paket API. Kosongkan jika belum ingin diaktifkan.</div>
                        @error('expired_at') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary py-2 fw-medium">Simpan & Daftarkan ke Akun Klien</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

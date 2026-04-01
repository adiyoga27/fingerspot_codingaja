@extends('layouts.admin')

@section('title', 'Edit Perangkat')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom-secondary d-flex align-items-center">
                <a href="{{ route('admin.devices.index') }}" class="btn btn-sm btn-light border me-3"><i class="bi bi-arrow-left"></i> Kembali</a>
                <h5 class="mb-0 fw-bold">Edit Detail Device <code class="fs-5 ms-2">{{ $device->cloud_id }}</code></h5>
            </div>
            
            <div class="card-body p-4">
                <form action="{{ route('admin.devices.update', $device) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label for="name" class="form-label fw-medium">Nama Alias Mesin</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name', $device->name) }}" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-5 border border-warning rounded p-3 bg-warning bg-opacity-10 position-relative">
                        <span class="position-absolute top-0 start-0 translate-middle badge rounded-pill bg-warning text-dark shadow-sm" style="margin-top: -10px; margin-left: 30px;">
                            Bypass Auth/Langganan
                        </span>
                        
                        <label class="form-label fw-medium mt-2">Mubah Masa Aktif Langganan Manual</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                            <input type="date" class="form-control @error('expired_at') is-invalid @enderror" name="expired_at" value="{{ old('expired_at', $device->expired_at ? $device->expired_at->format('Y-m-d') : '') }}">
                        </div>
                        <div class="form-text mt-2 mb-0">Hati-hati: Mengubah tanggal ini akan langsung memberikan akses API penuh kepada klien. Harap sesuaikan dengan bukti pembayaran invoice diluar sistem (Transfer Manual/Kas Kasir)</div>
                        @error('expired_at') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-success py-2 fw-medium"><i class="bi bi-save me-2"></i> Update Data Server Mesin</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

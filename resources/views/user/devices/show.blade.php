@extends('layouts.app')

@section('title', 'Detail Mesin')

@section('content')
<div class="mb-3">
    <a href="{{ route('user.devices.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar Serial Number</a>
</div>

<div class="row g-4 mb-4">
    <!-- Device Info Card -->
    <div class="col-12 col-md-4">
        <div class="card shadow-sm border-0 h-100 position-relative overflow-hidden">
            <div class="position-absolute top-0 end-0 p-3">
                @if($device->isExpired())
                    <span class="badge bg-danger rounded-pill"><i class="bi bi-x-circle me-1"></i> Expired</span>
                @else
                    <span class="badge bg-success rounded-pill"><i class="bi bi-check-circle me-1"></i> Aktif</span>
                @endif
            </div>
            
            <div class="card-body p-4 pt-5 text-center">
                <div class="mb-3">
                    <div class="bg-primary bg-opacity-10 text-primary d-inline-flex p-3 mx-auto rounded-circle">
                        <i class="bi bi-hdd-network fs-1"></i>
                    </div>
                </div>
                <h4 class="fw-bold mb-1">{{ $device->name }}</h4>
                <p class="text-muted font-monospace mb-4">{{ $device->cloud_id }}</p>
                
                <hr class="text-secondary opacity-25">
                
                <div class="text-start mt-4">
                    <p class="text-muted small mb-1">Masa Berlangganan API</p>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <h6 class="mb-0 fw-bold">
                            @if($device->expired_at)
                                S/d {{ $device->expired_at->format('d M Y') }}
                            @else
                                Belum Berlangganan
                            @endif
                        </h6>
                    </div>
                    
                    @if($device->isExpired())
                        <div class="alert alert-danger p-2 small mt-3 border-danger-subtle">
                            <i class="bi bi-exclamation-triangle-fill me-1"></i> Langganan expired. Komunikasi API ke perangkat akan ditolak.
                        </div>
                    @endif
                </div>
                
                <div class="d-grid mt-4">
                    <a href="{{ route('user.subscriptions.checkout', $device) }}" class="btn btn-warning fw-medium">
                        <i class="bi bi-cart-plus me-1"></i> Perpanjang Langganan
                    </a>
                </div>
                
                <div class="d-grid mt-2">
                    <a href="{{ route('user.api-test.index') }}?device_id={{ $device->id }}" class="btn btn-outline-primary fw-medium">
                        <i class="bi bi-terminal me-1"></i> Test Device Ini
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Webhook and Employee Stats -->
    <div class="col-12 col-md-8">
        
        <!-- Webhook Configuration -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3">
                <h6 class="mb-0 fw-bold"><i class="bi bi-link-45deg text-primary me-2"></i> Konfigurasi Webhook realtime</h6>
            </div>
            <div class="card-body p-4">
                <p class="text-muted small mb-4">Setel URL Webhook Anda untuk menerima data absensi (Log Txt) secara otomatis dan real-time dari perangkat ini ketika pegawai melakukan scan.</p>
                
                @php
                    $webhook = $device->webhooks->first();
                @endphp
                
                <form action="{{ route('user.devices.webhook.update', $device) }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label for="url" class="form-label fw-medium">Webhook Action URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-globe"></i></span>
                            <input type="url" class="form-control" id="url" name="url" placeholder="https://domain-anda.com/api/attendance/webhook" value="{{ old('url', $webhook->url ?? '') }}" required>
                        </div>
                    </div>
                    
                    <div class="mb-4 form-check form-switch mt-3">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_active" name="is_active" {{ (old('is_active') || ($webhook && $webhook->is_active)) ? 'checked' : '' }}>
                        <label class="form-check-label" for="is_active">Aktifkan pengiriman webhook</label>
                    </div>
                    
                    <div class="text-end">
                        <button type="submit" class="btn btn-primary rounded-pill px-4">
                            Sematkan Webhook
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <!-- Quick Stats Card -->
        <div class="row g-3">
            <div class="col-6">
                <div class="card shadow-sm border-0 h-100 bg-primary bg-gradient text-white">
                    <div class="card-body p-4">
                        <h6 class="text-white-50">Total Pegawai Teregistrasi</h6>
                        <h2 class="fw-bold mb-0">{{ $device->employees->count() }} <span class="fs-6 fw-normal">Orang</span></h2>
                    </div>
                    <a href="{{ route('user.employees.index') }}?device_id={{ $device->id }}" class="card-footer bg-transparent border-top border-light border-opacity-25 text-white text-decoration-none d-flex justify-content-between align-items-center">
                        <span class="small">Kelola Pegawai</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
            <div class="col-6">
                <div class="card shadow-sm border-0 h-100 bg-success bg-gradient text-white">
                    <div class="card-body p-4">
                        <h6 class="text-white-50">Data Log Absensi</h6>
                        <h2 class="fw-bold mb-0">{{ $device->attendanceLogs()->count() }} <span class="fs-6 fw-normal">Record</span></h2>
                    </div>
                    <a href="{{ route('user.attendance.index') }}?device_id={{ $device->id }}" class="card-footer bg-transparent border-top border-light border-opacity-25 text-white text-decoration-none d-flex justify-content-between align-items-center">
                        <span class="small">Lihat Data Presensi</span>
                        <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

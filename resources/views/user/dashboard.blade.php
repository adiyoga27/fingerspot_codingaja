@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-primary text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-1">Total Device</h6>
                        <h2 class="mb-0 fw-bold">{{ $devices->count() }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="bi bi-hdd-network fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-white-50 pb-3">
                <small>{{ $activeDevices }} device berlangganan aktif</small>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-success text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-1">Total Pegawai</h6>
                        <h2 class="mb-0 fw-bold">{{ $totalEmployees }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-white-50 pb-3">
                <small>Dari seluruh device</small>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-info text-white h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-1">Scan 7 Hari</h6>
                        <h2 class="mb-0 fw-bold">{{ $weeklyAttendanceLogs }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="bi bi-upc-scan fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 text-white-50 pb-3">
                <small>Record absensi masuk</small>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-12 col-lg-8">
        <div class="card h-100">
            <div class="card-header d-flex justify-content-between align-items-center py-3">
                <h5 class="mb-0">Daftar Serial Number Saya</h5>
                <a href="{{ route('user.devices.create') }}" class="btn btn-sm btn-primary">
                    <i class="bi bi-plus-lg"></i> Tambah SN
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Nama Mesin</th>
                                <th>Cloud ID (SN)</th>
                                <th>Status Langganan</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices->take(5) as $device)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3 text-primary">
                                                <i class="bi bi-hdd-fill"></i>
                                            </div>
                                            <div>
                                                <h6 class="mb-0">{{ $device->name }}</h6>
                                                <small class="text-muted">ID: {{ $device->id }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td><code>{{ $device->cloud_id }}</code></td>
                                    <td>
                                        @if($device->isExpired())
                                            <span class="badge bg-danger">Expired</span>
                                        @else
                                            <span class="badge bg-success">Aktif s/d {{ $device->expired_at->format('d M Y') }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{ route('user.devices.show', $device) }}" class="btn btn-sm btn-outline-primary">Detail</a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">
                                        <i class="bi bi-info-circle fs-4 d-block mb-2"></i>
                                        Belum ada mesin absensi yang ditambahkan.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if($devices->count() > 5)
                <div class="card-footer bg-white text-center py-3">
                    <a href="{{ route('user.devices.index') }}" class="text-decoration-none">Lihat Semua Device <i class="bi bi-arrow-right"></i></a>
                </div>
            @endif
        </div>
    </div>
    
    <div class="col-12 col-lg-4">
        <div class="card h-100 bg-dark text-white shadow-lg border-0" style="background: linear-gradient(145deg, #2b2e4a 0%, #000000 100%);">
            <div class="card-body text-center p-5 d-flex flex-column justify-content-center">
                <i class="bi bi-lightning-charge-fill text-warning fs-1 mb-3 shadow-sm rounded-circle p-3 bg-white bg-opacity-10 d-inline-block mx-auto"></i>
                <h4 class="fw-bold mb-3">API Tester Interaktif</h4>
                <p class="text-white-50 mb-4">Lakukan testing API secara langsung dari dashboard Anda tanpa perlu Postman atau CURL.</p>
                <a href="{{ route('user.api-test.index') }}" class="btn btn-warning rounded-pill px-4 py-2 fw-medium text-dark shadow-sm">
                    Coba Sekarang <i class="bi bi-arrow-right-short fs-5 align-middle"></i>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

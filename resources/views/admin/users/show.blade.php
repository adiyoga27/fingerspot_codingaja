@extends('layouts.admin')

@section('title', 'Detail Klien')

@section('content')
<div class="mb-3">
    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Daftar User</a>
</div>

<div class="row g-4">
    <div class="col-12 col-xl-4">
        <!-- User Profile Card -->
        <div class="card shadow-sm border-0 mb-4 h-100">
            <div class="card-header bg-white py-3 border-bottom-secondary">
                <h6 class="mb-0 fw-bold">Profil Akun Klien</h6>
            </div>
            <div class="card-body text-center p-4">
                <div class="bg-primary bg-opacity-10 text-primary d-inline-flex p-4 rounded-circle mb-3">
                    <i class="bi bi-person-bounding-box fs-1"></i>
                </div>
                <h4 class="fw-bold mb-1">{{ $user->name }}</h4>
                <p class="text-muted mb-3">{{ $user->email }}</p>
                
                <div class="d-flex justify-content-center gap-2 mb-4">
                    @if($user->role == 'superadmin')
                        <span class="badge bg-danger px-3 py-2"><i class="bi bi-shield-lock me-1"></i> Superadmin</span>
                    @else
                        <span class="badge bg-primary px-3 py-2"><i class="bi bi-building me-1"></i> Klien Regular</span>
                    @endif
                    <span class="badge bg-secondary px-3 py-2">Terdaftar: {{ $user->created_at->format('M Y') }}</span>
                </div>
                
                <hr class="border-secondary opacity-25">
                
                <!-- Role Management Form -->
                <form action="{{ route('admin.users.role.update', $user) }}" method="POST" class="text-start mt-4 bg-light p-3 rounded" onsubmit="return confirm('Yakin ingin mengubah tingkat akses akun ini?');">
                    @csrf
                    <label class="form-label fw-medium small text-muted text-uppercase">Ubah Tingkat Akses (Role)</label>
                    <div class="input-group">
                        <select name="role" class="form-select" {{ $user->id == auth()->id() ? 'disabled' : '' }}>
                            <option value="user" {{ $user->role == 'user' ? 'selected' : '' }}>User Regular</option>
                            <option value="superadmin" {{ $user->role == 'superadmin' ? 'selected' : '' }}>Super Admin</option>
                        </select>
                        <button type="submit" class="btn btn-warning" {{ $user->id == auth()->id() ? 'disabled' : '' }}>Simpan</button>
                    </div>
                    @if($user->id == auth()->id())
                        <div class="form-text text-danger small mt-1">Anda tidak dapat mengubah role akun Anda sendiri.</div>
                    @endif
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-xl-8">
        <!-- User's Devices -->
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom-secondary d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Perangkat Milik {{ $user->name }}</h6>
                <span class="badge bg-primary rounded-pill">{{ $user->devices->count() }} Mesin</span>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Nama Mesin</th>
                                <th>Cloud ID</th>
                                <th>Status Langganan</th>
                                <th class="text-end pe-4">Aksi Setup</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($user->devices as $device)
                                <tr>
                                    <td class="ps-4 fw-medium">{{ $device->name }}</td>
                                    <td><code class="bg-light border px-2 py-1 rounded">{{ $device->cloud_id }}</code></td>
                                    <td>
                                        @if($device->isExpired())
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle rounded-pill">EXPIRED</span>
                                        @else
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif s/d {{ $device->expired_at->format('d/m/Y') }}</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <!-- Note: Admin usually doesn't need to full configure user device, but they can view it -->
                                        <button class="btn btn-sm btn-light border text-secondary" disabled>Only User</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted">Klien ini belum mendaftarkan SN satupun.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

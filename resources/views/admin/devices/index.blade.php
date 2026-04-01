@extends('layouts.admin')

@section('title', 'Manajemen Serial Number (Admin)')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-secondary">
        <h5 class="mb-0 fw-bold">Semua Perangkat Klien</h5>
        <a href="{{ route('admin.devices.create') }}" class="btn btn-sm btn-primary px-3 rounded-pill">
            <i class="bi bi-plus-lg me-1"></i> Daftarkan SN Manual
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">Pemilik (Klien)</th>
                        <th>Nama Mesin</th>
                        <th>Cloud ID (SN)</th>
                        <th>Status Aktif</th>
                        <th>Expired Pada</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devices as $device)
                        <tr>
                            <td class="ps-4">
                                @forelse($device->users as $user)
                                    <div class="fw-bold">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                @empty
                                    <span class="text-secondary fst-italic">Tanpa Pemilik</span>
                                @endforelse
                            </td>
                            <td class="fw-medium">{{ $device->name }}</td>
                            <td><code class="px-2 py-1 bg-light border text-dark rounded">{{ $device->cloud_id }}</code></td>
                            <td>
                                @if($device->status)
                                    <span class="badge bg-success">Online/Aktif</span>
                                @else
                                    <span class="badge bg-secondary">Offline/Disable</span>
                                @endif
                            </td>
                            <td>
                                @if($device->isExpired())
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1">Expired ({{ $device->expired_at ? $device->expired_at->format('d M y') : '-' }})</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1">Aktif ({{ $device->expired_at->format('d M y') }})</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.devices.edit', $device) }}" class="btn btn-sm btn-outline-warning border">
                                    <i class="bi bi-pencil me-1"></i> Edit
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">Belum ada mesin absensi didalam sistem.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($devices->hasPages())
    <div class="card-footer bg-white py-3 border-top-0">
        {{ $devices->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

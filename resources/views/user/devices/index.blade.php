@extends('layouts.app')

@section('title', 'Manajemen Serial Number')

@section('content')
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold"><i class="bi bi-hdd-network text-primary me-2"></i>Daftar Serial Number Mesin Anda</h5>
        <a href="{{ route('user.devices.create') }}" class="btn btn-primary btn-sm rounded-pill px-3">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mesin
        </a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Nama Mesin</th>
                        <th>Cloud ID / SN</th>
                        <th>Status</th>
                        <th>Masa Aktif</th>
                        <th class="text-end pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($devices as $index => $device)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td>
                                <div class="fw-medium text-dark">{{ $device->name }}</div>
                            </td>
                            <td><code class="bg-light p-1 rounded">{{ $device->cloud_id }}</code></td>
                            <td>
                                @if($device->status)
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill">Aktif</span>
                                @else
                                    <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                @if($device->isExpired())
                                    <span class="text-danger small fw-medium"><i class="bi bi-x-circle me-1"></i>Habis ({{ $device->expired_at ? $device->expired_at->format('d M Y') : 'Belum Berlangganan' }})</span>
                                @else
                                    <span class="text-success small fw-medium"><i class="bi bi-check-circle me-1"></i>{{ $device->expired_at->format('d M Y') }}</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('user.devices.show', $device) }}" class="btn btn-sm btn-light border text-primary" data-bs-toggle="tooltip" title="Lihat Detail & Konfigurasi">
                                    <i class="bi bi-gear-fill"></i> Atur
                                </a>
                                <a href="{{ route('user.subscriptions.checkout', $device) }}" class="btn btn-sm btn-warning" data-bs-toggle="tooltip" title="Perpanjang Langganan">
                                    <i class="bi bi-cart-plus"></i>
                                </a>
                                <form action="{{ route('user.devices.destroy', $device) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mesin ini dari akun Anda?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger" data-bs-toggle="tooltip" title="Hapus Mesin">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted mb-3">
                                    <i class="bi bi-inbox fs-1"></i>
                                </div>
                                <h5>Belum Ada Mesin Absensi</h5>
                                <p class="text-muted mb-4">Tambahkan Serial Number / Cloud ID mesin Fingerspot Anda untuk mulai mengelola.</p>
                                <a href="{{ route('user.devices.create') }}" class="btn btn-outline-primary">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Mesin Pertama Anda
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function(){
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });
</script>
@endpush

@extends('layouts.app')

@section('title', 'Manajemen Pegawai')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <div class="row g-3 align-items-center justify-content-between">
            <div class="col-12 col-md-5">
                <form method="GET" action="{{ route('user.employees.index') }}" class="d-flex">
                    <select name="device_id" id="device_id" class="form-select border-primary-subtle bg-light me-2">
                        <option value="">-- Semua Mesin --</option>
                        @foreach($devices as $device)
                            <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                {{ $device->name }} 
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-outline-primary fw-medium px-4">Filter</button>
                </form>
            </div>
            <div class="col-12 col-md-auto text-md-end">
                <a href="{{ route('user.employees.create') }}" class="btn btn-primary rounded-pill px-4 shadow-sm">
                    <i class="bi bi-person-plus-fill me-1"></i> Tambah Pegawai Baru
                </a>
                <button class="btn btn-outline-secondary rounded-pill ms-2" data-bs-toggle="tooltip" title="Tarik data pegawai baru dari Cloud">
                    <i class="bi bi-cloud-download me-1"></i> Sinkronisasi
                </button>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Daftar Pegawai</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No</th>
                        <th>Mesin Asal</th>
                        <th>PIN</th>
                        <th>Nama Pegawai</th>
                        <th>Hak Akses / Privilege</th>
                        <th>Shift Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($employees as $index => $employee)
                        <tr>
                            <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-hdd-fill text-muted me-1"></i>{{ $employee->device->name ?? 'Unknown Device' }}</span></td>
                            <td><code class="fs-6 px-2 py-1 bg-primary bg-opacity-10 text-primary rounded fw-bold">{{ $employee->pin }}</code></td>
                            <td>
                                <div class="fw-bold">{{ $employee->name }}</div>
                            </td>
                            <td>
                                @if($employee->privilege == 14 || $employee->privilege == 1)
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle"><i class="bi bi-shield-lock-fill me-1"></i>Administrator</span>
                                @else
                                    <span class="badge bg-success-subtle text-success border border-success-subtle"><i class="bi bi-person-badge-fill me-1"></i>User/Pegawai biasa</span>
                                @endif
                            </td>
                            <td>
                                @php
                                    $shifts = $employee->shifts()->where('date', date('Y-m-d'))->get();
                                @endphp
                                @forelse($shifts as $shift)
                                    <span class="badge" style="background-color: {{ $shift->color ?? '#6c757d' }}">{{ $shift->name }} ({{ date('H:i', strtotime($shift->start_time)) }} - {{ date('H:i', strtotime($shift->end_time)) }})</span>
                                @empty
                                    <span class="text-muted small fst-italic">Tanpa Shift</span>
                                @endforelse
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div class="text-muted border rounded p-4 d-inline-block bg-light">
                                    <i class="bi bi-people fs-1 d-block mb-3"></i>
                                    <h5>Tidak ada data pegawai</h5>
                                    <p class="mb-0">Tambahkan pegawai lewat tombol diatas atau lakukan sinkronisasi.</p>
                                </div>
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

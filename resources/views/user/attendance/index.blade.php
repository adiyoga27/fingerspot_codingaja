@extends('layouts.app')

@section('title', 'Data Absensi')

@section('content')
<div class="card shadow-sm border-0 mb-4">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('user.attendance.index') }}" class="row g-3 align-items-end">
            <div class="col-12 col-md-4">
                <label for="device_id" class="form-label fw-medium"><i class="bi bi-hdd text-primary me-1"></i> Pilih Mesin Absensi</label>
                <select name="device_id" id="device_id" class="form-select border-primary-subtle bg-light">
                    <option value="">-- Semua Mesin --</option>
                    @foreach($devices as $device)
                        <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                            {{ $device->name }} 
                        </option>
                    @endforeach
                </select>
            </div>
            
            <div class="col-12 col-md-3">
                <label for="start_date" class="form-label fw-medium"><i class="bi bi-calendar3 text-primary me-1"></i> Tanggal Awal</label>
                <input type="date" class="form-control" name="start_date" id="start_date" value="{{ request('start_date', date('Y-m-01')) }}">
            </div>
            
            <div class="col-12 col-md-3">
                <label for="end_date" class="form-label fw-medium"><i class="bi bi-calendar3 text-primary me-1"></i> Tanggal Akhir</label>
                <input type="date" class="form-control" name="end_date" id="end_date" value="{{ request('end_date', date('Y-m-t')) }}">
            </div>
            
            <div class="col-12 col-md-2">
                <button type="submit" class="btn btn-primary w-100 fw-medium">
                    <i class="bi bi-search me-1"></i> Filter Data
                </button>
            </div>
        </form>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3">
        <h5 class="mb-0 fw-bold">Log Absensi Harian</h5>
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
                        <th>Waktu Presensi</th>
                        <th>Status Presensi</th>
                        <th>Verifikasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $index => $log)
                        <tr>
                            <td class="ps-4 text-muted">{{ $logs->firstItem() + $index }}</td>
                            <td><span class="badge bg-light text-dark border"><i class="bi bi-hdd-fill text-muted me-1"></i>{{ $log->device->name ?? 'Unknown Device' }}</span></td>
                            <td><code class="px-2 py-1 bg-light rounded text-dark fw-bold">{{ $log->employee_pin }}</code></td>
                            <td>
                                @if($log->employee)
                                    <div class="fw-medium text-primary"><i class="bi bi-person-circle me-1"></i> {{ $log->employee->name }}</div>
                                @else
                                    <span class="text-muted fst-italic">Data Pegawai Tdk Tersedia</span>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $log->scan_time->format('d M Y') }}</div>
                                <div class="text-secondary small">{{ $log->scan_time->format('H:i:s') }}</div>
                            </td>
                            <td>
                                @php
                                    // 0=Masuk, 1=Pulang, 2=Masuk Lembur, 3=Pulang Lembur dst. Adjust based on your firmware version standard.
                                    $statusScan = $log->status_scan;
                                    $badgeColor = 'secondary';
                                    $statusLabel = 'Unknown';
                                    
                                    if ($statusScan == 0) { $statusLabel = 'Masuk'; $badgeColor = 'success'; }
                                    elseif ($statusScan == 1) { $statusLabel = 'Pulang'; $badgeColor = 'danger'; }
                                    elseif ($statusScan == 2) { $statusLabel = 'Lembur Masuk'; $badgeColor = 'primary'; }
                                    elseif ($statusScan == 3) { $statusLabel = 'Lembur Pulang'; $badgeColor = 'warning'; }
                                    elseif ($statusScan == 4) { $statusLabel = 'Mulai Istirahat'; $badgeColor = 'info'; }
                                    elseif ($statusScan == 5) { $statusLabel = 'Selesai Istirahat'; $badgeColor = 'success'; }
                                @endphp
                                <span class="badge bg-{{ $badgeColor }}-subtle text-{{ $badgeColor }} border border-{{ $badgeColor }}-subtle rounded-pill px-3">{{ $statusLabel }}</span>
                            </td>
                            <td>
                                @php
                                    // Verify mode mapping: 0=PW, 1=Finger, 2=Card, etc.
                                    $verifyMode = $log->verify_mode;
                                    $verifyIcon = 'bi-fingerprint';
                                    $verifyText = 'Sidik Jari';
                                    
                                    if ($verifyMode == 0) { $verifyIcon = 'bi-key'; $verifyText = 'Password'; }
                                    elseif ($verifyMode == 1) { $verifyIcon = 'bi-fingerprint'; $verifyText = 'Sidik Jari'; }
                                    elseif ($verifyMode == 2) { $verifyIcon = 'bi-person-badge'; $verifyText = 'Kartu RFID'; }
                                    elseif ($verifyMode == 15) { $verifyIcon = 'bi-emoji-smile'; $verifyText = 'Wajah / Biometrik Lanjut'; }
                                @endphp
                                <span class="text-muted small"><i class="bi {{ $verifyIcon }} me-1"></i> {{ $verifyText }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted border rounded p-4 d-inline-block bg-light">
                                    <i class="bi bi-search fs-1 d-block mb-3"></i>
                                    <h5>Tidak ada Data Absensi</h5>
                                    <p class="mb-0">Tidak ditemukan log absensi pada rentang tanggal dan filter mesin tersebut.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    
    @if($logs->hasPages())
    <div class="card-footer bg-white border-top-0 py-3">
        {{ $logs->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

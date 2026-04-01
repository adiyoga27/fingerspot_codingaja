@extends('layouts.admin')

@section('title', 'Bypass Langganan / Override Paket')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-body p-4 bg-warning bg-opacity-10 rounded border border-warning border-opacity-50">
                <div class="d-flex align-items-start">
                    <i class="bi bi-h-square-fill text-warning fs-1 me-4 mt-1 shadow-sm rounded"></i>
                    <div>
                        <h5 class="fw-bold text-dark">Alat Bypass Langganan Manual</h5>
                        <p class="text-muted mb-0">Halaman ini diperuntukkan untuk Anda memberikan akses langganan kepada klien yang mungkin melakukan transaksi pembayaran diluar sistem e-payment Midtrans (Contoh: Transfer manual ke rekening bank Anda, Pembayaran Cash dll). Pilih mesin, tentukan lama tambahan bulan, dan sistem akan langsung memperbarui hak akses Cloud API mereka.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-xl-5">
        <div class="card shadow-sm border-0 h-100 position-relative overflow-hidden">
            <!-- Pattern bg -->
            <div class="position-absolute top-0 end-0 opacity-10 p-3" style="font-size: 10rem; line-height: 1; margin-top: -30px; margin-right: -20px;"><i class="bi bi-gear-fill text-warning"></i></div>

            <div class="card-header bg-white py-3 border-bottom-secondary position-relative z-1">
                <h6 class="mb-0 fw-bold"><i class="bi bi-terminal-plus text-primary me-2"></i> Input Manual Bypass (Bulan)</h6>
            </div>
            
            <div class="card-body p-4 position-relative z-1 ">
                <form action="{{ route('admin.subscriptions.override', '___DEVICE_ID___') }}" method="POST" id="overrideForm" onsubmit="return validateOverride(event)">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="device_id" class="form-label fw-medium text-dark"><i class="bi bi-pc-display me-1 text-secondary"></i> SN Perangkat Target <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg border-primary shadow-sm @error('device_id') is-invalid @enderror" id="device_id" name="device_id" required>
                            <option value="">-- Pilih SN / Mesin Klien --</option>
                            @foreach($devices as $device)
                                <option value="{{ $device->id }}">
                                    {{ $device->name }} 
                                    (Pemilik: {{ $device->users->first()->name ?? 'Tanpa Pemilik' }} | 
                                     Status: {{ $device->isExpired() ? 'EXPIRED' : 'AKTIF' }})
                                </option>
                            @endforeach
                        </select>
                        <div class="form-text">Pilih dengan teliti perangkat tujuan.</div>
                    </div>

                    <div class="mb-5">
                        <label for="months" class="form-label fw-medium text-dark"><i class="bi bi-calendar-range me-1 text-secondary"></i> Tambahan Durasi (Bulan) <span class="text-danger">*</span></label>
                        <div class="input-group input-group-lg shadow-sm">
                            <input type="number" class="form-control border-warning bg-light fw-bold" id="months" name="months" min="1" max="60" value="1" required>
                            <span class="input-group-text bg-warning text-dark border-warning fw-medium">Bulan Dari Hari Ini</span>
                        </div>
                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-warning btn-lg fw-bold shadow-sm d-flex justify-content-center align-items-center">
                            <i class="bi bi-shield-lock-fill fs-5 me-2"></i> Eksekusi Pembaruan Akses!
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-xl-7">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 border-bottom-secondary">
                <h6 class="mb-0 fw-bold">Live Status Registrasi SN (Real-Time)</h6>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive" style="max-height: 500px">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light sticky-top shadow-sm z-0">
                            <tr>
                                <th class="ps-4">No</th>
                                <th>Klien</th>
                                <th>Cloud ID</th>
                                <th>Status Terkini</th>
                                <th class="text-center pe-4">Sisa Masa Aktif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $index => $device)
                                <tr>
                                    <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                    <td>
                                        <div class="fw-medium text-dark">{{ $device->users->first()->name ?? 'N/A' }}</div>
                                    </td>
                                    <td><code class="bg-light px-2 py-1 rounded text-dark fw-bold border">{{ $device->cloud_id }}</code></td>
                                    <td>
                                        @if($device->isExpired())
                                            <span class="badge bg-danger">Terblokir API-nya</span>
                                        @else
                                            <span class="badge bg-success">Akses Terbuka</span>
                                        @endif
                                    </td>
                                    <td class="text-center pe-4">
                                        @if($device->expired_at)
                                            @php
                                                $daysLeft = now()->diffInDays($device->expired_at, false);
                                            @endphp
                                            
                                            @if($daysLeft < 0)
                                                <span class="text-danger small fw-bold">Expired {{ abs(intval($daysLeft)) }} Hari yll</span>
                                            @elseif($daysLeft <= 7)
                                                <span class="text-warning text-dark small fw-bold">Sisa {{ ceil($daysLeft) }} Hari (Hampir Habis)</span>
                                            @else
                                                <span class="text-success small fw-medium">{{ $device->expired_at->format('d M Y') }}</span>
                                            @endif
                                        @else
                                            <span class="text-muted small">Belum Distel</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">Sistem belum memiliki device terdaftar sama sekali.</td>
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

@push('scripts')
<script>
    function validateOverride(e) {
        const sel = document.getElementById('device_id');
        if(!sel.value) {
            alert('Harap pilih mesin/device terlebih dahulu.');
            e.preventDefault();
            return false;
        }
        
        let confirmAction = confirm('PERHATIAN ADMINISTRATOR!\n\nAnda akan memberikan akses langganan mesin ' + sel.options[sel.selectedIndex].text + ' secara manual sebanyak ' + document.getElementById('months').value + ' Bulan.\n\nTindakan ini akan meng-overwrite tanggal Expired perangkat. Lanjutkan?');
        
        if(confirmAction) {
            // Modify form action route device param
            const form = document.getElementById('overrideForm');
            let baseAction = form.action;
            form.action = baseAction.replace('___DEVICE_ID___', sel.value);
            return true;
        }
        
        e.preventDefault();
        return false;
    }
</script>
@endpush

@extends('layouts.app')

@section('title', 'Langganan Mesin Absensi')

@section('content')
<div class="row g-4 mb-5">
    <!-- Active Devices & Subscriptions -->
    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-secondary">
                <h5 class="mb-0 fw-bold"><i class="bi bi-hdd-network text-primary me-2"></i>Status Serial Number</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Mesin Absensi</th>
                                <th>Cloud ID</th>
                                <th>Status Paket</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($devices as $device)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold">{{ $device->name }}</div>
                                    </td>
                                    <td><code>{{ $device->cloud_id }}</code></td>
                                    <td>
                                        @if($device->isExpired())
                                            <div class="text-danger small fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> EXPIRED</div>
                                            <div class="text-muted small">Akses API ditutup. ({{ $device->expired_at ? $device->expired_at->format('d M Y') : '-' }})</div>
                                        @else
                                            <div class="text-success small fw-bold mb-1"><i class="bi bi-check-circle-fill me-1"></i> AKTIF</div>
                                            <div class="text-muted small">S/d {{ $device->expired_at->format('d M Y') }}</div>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <form action="{{ route('user.subscriptions.checkout', $device) }}" method="POST" class="d-inline-flex gap-2">
                                            @csrf
                                            <select name="months" class="form-select form-select-sm" style="width: 120px;" required>
                                                <option value="1">1 Bulan (Rp 50K)</option>
                                                <option value="3">3 Bulan (Rp 150K)</option>
                                                <option value="6">6 Bulan (Rp 300K)</option>
                                                <option value="12">12 Bulan (Rp 600K)</option>
                                            </select>
                                            <button type="submit" class="btn btn-sm {{ $device->isExpired() ? 'btn-primary' : 'btn-outline-primary border' }}">
                                                Perpanjang
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="text-muted mb-3"><i class="bi bi-hdd-network-fill fs-1"></i></div>
                                        <h5>Belum ada mesin absensi terdaftar</h5>
                                        <p class="text-muted">Klik tombol di bawah ini untuk menambahkan mesin SN baru.</p>
                                        <a href="{{ route('user.devices.create') }}" class="btn btn-primary mt-2">Daftar Serial Number</a>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Pricing Info Panel -->
    <div class="col-12 col-xl-4">
        <div class="card shadow border-primary border-opacity-50 h-100 bg-gradient text-white position-relative overflow-hidden" style="background-color: #0b5ed7;">
            <!-- Decorative circle -->
            <div class="position-absolute top-0 end-0 translate-middle text-white opacity-10" style="width: 250px; height: 250px; background: radial-gradient(circle, white 0%, transparent 70%); border-radius: 50%;"></div>
            
            <div class="card-body p-4 p-xl-5 z-1 position-relative d-flex flex-column justify-content-center h-100">
                <span class="badge bg-warning text-dark mb-3 w-auto align-self-start py-2 px-3 fw-bold fs-6 shadow-sm">
                    PAKET FLAT FLAT
                </span>
                
                <h3 class="fw-bold mb-1">Rp 50.000</h3>
                <p class="text-white-50 fw-medium fs-5 mb-4">Per Mesin / Bulan</p>
                
                <hr class="border-light opacity-25">
                
                <ul class="list-unstyled mb-0">
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-check2-circle fs-4 me-3 text-warning"></i> Unlimited Data Karyawan</li>
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-check2-circle fs-4 me-3 text-warning"></i> Unlimited Kuota Scan / Transaksi Request</li>
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-check2-circle fs-4 me-3 text-warning"></i> Realtime Webhook Logs (Auto-Push)</li>
                    <li class="mb-3 d-flex align-items-center"><i class="bi bi-check2-circle fs-4 me-3 text-warning"></i> Full API Access Tester (All Endpoints)</li>
                    <li class="d-flex align-items-center"><i class="bi bi-check2-circle fs-4 me-3 text-warning"></i> Gratis Update Firmware & Maintenance</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<!-- Transaction History -->
<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom-secondary">
        <h5 class="mb-0 fw-bold"><i class="bi bi-receipt text-secondary me-2"></i>Riwayat Transaksi Langganan Anda</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Order / Invoice</th>
                        <th>Mesin / SN</th>
                        <th>Tanggal Transaksi</th>
                        <th>Nominal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td class="ps-4"><code class="fs-6 py-1 px-2 rounded bg-light text-dark fw-bold border">{{ $trx->order_id }}</code></td>
                            <td>
                                <div><span class="fw-medium">{{ $trx->subscription->device->name ?? 'Unknown Device' }}</span></div>
                                <div class="small text-muted font-monospace">{{ $trx->subscription->device->cloud_id ?? '-' }}</div>
                            </td>
                            <td>{{ $trx->created_at->format('d M Y - H:i') }}</td>
                            <td><span class="fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</span></td>
                            <td>
                                @if($trx->status == 'success')
                                    <span class="badge bg-success py-2 px-3 fw-medium"><i class="bi bi-check-circle me-1"></i> LUNAS</span>
                                @elseif($trx->status == 'pending')
                                    <span class="badge bg-warning text-dark py-2 px-3 fw-medium"><i class="bi bi-hourglass-split me-1"></i> PENDING / UNPAID</span>
                                @else
                                    <span class="badge bg-danger py-2 px-3 fw-medium"><i class="bi bi-x-circle me-1"></i> GAGAL / EXPIRED</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">Belum ada riwayat transaksi pembayaran.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($transactions->hasPages())
    <div class="card-footer bg-white py-3 border-top-0">
        {{ $transactions->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>
@endsection

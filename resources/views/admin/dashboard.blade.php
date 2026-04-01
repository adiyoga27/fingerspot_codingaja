@extends('layouts.admin')

@section('title', 'Superadmin Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-primary text-white h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-1">Total Klien / User</h6>
                        <h2 class="mb-0 fw-bold">{{ $totalUsers }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="bi bi-people-fill fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-primary border-top border-light border-opacity-25 text-white-50 pb-3">
                <a href="{{ route('admin.users.index') }}" class="text-white text-decoration-none d-flex justify-content-between align-items-center">
                    <span class="small">Lihat Data Klien</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-info text-white h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-1">Total Mesin</h6>
                        <h2 class="mb-0 fw-bold">{{ $totalDevices }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="bi bi-hdd-network-fill fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-info border-top border-light border-opacity-25 text-white-50 pb-3">
                <a href="{{ route('admin.devices.index') }}" class="text-white text-decoration-none d-flex justify-content-between align-items-center">
                    <span class="small">Kelola Serial Number</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-success text-white h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-white-50 text-uppercase mb-1">Pendapatan Bulan Ini</h6>
                        <h3 class="mb-0 fw-bold">Rp {{ number_format($monthlyRevenue, 0, ',', '.') }}</h3>
                    </div>
                    <div class="bg-white bg-opacity-25 p-3 rounded-circle">
                        <i class="bi bi-wallet2 fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-success border-top border-light border-opacity-25 text-white-50 pb-3">
                <a href="{{ route('admin.transactions.index') }}" class="text-white text-decoration-none d-flex justify-content-between align-items-center">
                    <span class="small">Laporan Transaksi</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
    
    <div class="col-12 col-sm-6 col-xl-3">
        <div class="card bg-warning text-dark h-100 border-0 shadow-sm">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="text-dark text-opacity-75 text-uppercase mb-1">Request API (30 Hari)</h6>
                        <h2 class="mb-0 fw-bold">{{ $apiTestStats }}</h2>
                    </div>
                    <div class="bg-white bg-opacity-50 p-3 rounded-circle text-dark">
                        <i class="bi bi-bar-chart-fill fs-3"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-warning border-top border-dark border-opacity-10 text-dark text-opacity-75 pb-3">
                <span class="small">Aktivitas Testing Developer</span>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Recent Transactions -->
    <div class="col-12 col-lg-8">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center border-bottom-secondary">
                <h5 class="mb-0 fw-bold">Transaksi Terbaru</h5>
                <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-secondary">Semua</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Invoice</th>
                                <th>Klien</th>
                                <th>Mesin</th>
                                <th>Nominal</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $trx)
                                <tr>
                                    <td class="ps-4">
                                        <code class="text-dark fw-bold border bg-light px-2 py-1 rounded">{{ explode('-', $trx->order_id)[1] ?? $trx->order_id }}</code>
                                        <div class="small text-muted mt-1">{{ $trx->created_at->format('d M H:i') }}</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-2 me-2">
                                                <i class="bi bi-person-fill"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $trx->user->name ?? 'User Terhapus' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="fw-medium">{{ $trx->subscription->device->name ?? '-' }}</div>
                                        <div class="small text-muted font-monospace">{{ $trx->subscription->device->cloud_id ?? '-' }}</div>
                                    </td>
                                    <td class="fw-bold">Rp {{ number_format($trx->amount, 0, ',', '.') }}</td>
                                    <td>
                                        @if($trx->status == 'success')
                                            <span class="badge bg-success-subtle text-success border border-success-subtle px-2 py-1"><i class="bi bi-check-circle me-1"></i> Sukses</span>
                                        @elseif($trx->status == 'pending')
                                            <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-2 py-1"><i class="bi bi-hourglass me-1"></i> Pending</span>
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-1"><i class="bi bi-x-circle me-1"></i> Batal</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-muted">Belum ada transaksi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    
    <!-- System Tools / Quick Actions -->
    <div class="col-12 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
            <div class="card-header bg-white py-3 border-bottom-secondary">
                <h5 class="mb-0 fw-bold">Admin Tools</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-3">
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary d-flex align-items-center text-start p-3">
                        <div class="bg-primary bg-opacity-10 p-3 rounded me-3 text-primary">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">Kelola Data Klien</h6>
                            <small class="text-muted d-block">Manajemen user dan hak akses (Role)</small>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.subscriptions.index') }}" class="btn btn-outline-warning d-flex align-items-center text-start p-3">
                        <div class="bg-warning bg-opacity-10 p-3 rounded me-3 text-warning">
                            <i class="bi bi-key fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">Akses Manual Langganan</h6>
                            <small class="text-dark text-opacity-75 d-block">Bypass manual status berlangganan mesin</small>
                        </div>
                    </a>
                    
                    <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-info d-flex align-items-center text-start p-3">
                        <div class="bg-info bg-opacity-10 p-3 rounded me-3 text-info">
                            <i class="bi bi-hdd-network fs-4"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold text-dark">Monitoring Device</h6>
                            <small class="text-dark text-opacity-75 d-block">Lihat status koneksi seluruh SN Mesin</small>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@extends('layouts.admin')

@section('title', 'Semua Transaksi Klien')

@section('content')
<div class="row mb-4">
    <div class="col-12 col-md-4">
        <div class="card bg-success text-white border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase mb-2">Total Pendapatan (Sukses)</h6>
                <h3 class="mb-0 fw-bold">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card bg-warning text-dark border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-dark text-opacity-75 text-uppercase mb-2">Potensi Menunggu (Pending)</h6>
                <h3 class="mb-0 fw-bold">Rp {{ number_format($pendingRevenue, 0, ',', '.') }}</h3>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-4">
        <div class="card bg-primary text-white border-0 shadow-sm h-100">
            <div class="card-body">
                <h6 class="text-white-50 text-uppercase mb-2">Jumlah Order Bulanan</h6>
                <h3 class="mb-0 fw-bold">{{ $transactions->total() }} <span class="fs-6 fw-normal">Trx</span></h3>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-header bg-white py-3 border-bottom-secondary d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold">Riwayat Pembayaran Klien</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="ps-4">No. Order / Tanggal</th>
                        <th>Klien (User)</th>
                        <th>Perangkat Tujuan</th>
                        <th>Gateway</th>
                        <th>Nominal Tagihan</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Detail</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($transactions as $trx)
                        <tr>
                            <td class="ps-4">
                                <code class="bg-light px-2 py-1 rounded text-dark fs-6 fw-bold border">{{ $trx->order_id }}</code>
                                <div class="small text-muted mt-1">{{ $trx->created_at->format('d M Y, H:i') }} WIB</div>
                            </td>
                            <td>
                                <div class="fw-bold text-primary">{{ $trx->user->name ?? 'User Terhapus' }}</div>
                                <div class="small text-muted">{{ $trx->user->email ?? '-' }}</div>
                            </td>
                            <td>
                                @if($trx->subscription && $trx->subscription->device)
                                    <div class="fw-medium">{{ $trx->subscription->device->name }}</div>
                                    <div class="small text-muted font-monospace">{{ $trx->subscription->device->cloud_id }}</div>
                                @else
                                    <span class="text-danger fst-italic">Mesin/Langganan Dihapus</span>
                                @endif
                            </td>
                            <td>
                                @if($trx->payment_type)
                                    <span class="badge bg-secondary">{{ strtoupper(str_replace('_', ' ', $trx->payment_type)) }}</span>
                                @else
                                    <span class="text-muted small">Belum Dibayar</span>
                                @endif
                            </td>
                            <td class="fw-bold fs-6">
                                Rp {{ number_format($trx->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if($trx->status == 'success' || $trx->status == 'settlement' || $trx->status == 'capture')
                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Sukses / Lunas</span>
                                @elseif($trx->status == 'pending')
                                    <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle px-3 py-2 rounded-pill"><i class="bi bi-hourglass-split me-1"></i> Menunggu Bayar</span>
                                @else
                                    <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-3 py-2 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> Batal / Expired</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('admin.transactions.show', $trx) }}" class="btn btn-sm btn-outline-info rounded-circle" data-bs-toggle="tooltip" title="Lihat rincian lengkap pembayaran ini">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="text-muted mb-3"><i class="bi bi-receipt-cutoff fs-1"></i></div>
                                <h5>Sistem Belum  Menerima Transaksi</h5>
                                <p class="text-muted mb-0">Riwayat transaksi pembelian paket berlangganan klien akan muncul di sini.</p>
                            </td>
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

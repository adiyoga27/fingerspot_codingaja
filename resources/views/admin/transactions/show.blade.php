@extends('layouts.admin')

@section('title', 'Rincian Transaksi Klien')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="mb-3">
            <a href="{{ route('admin.transactions.index') }}" class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-left"></i> Kembali ke Riwayat Transaksi</a>
        </div>

        <div class="card shadow-sm border-0 position-relative">
            <!-- Transaction Status Ribbon -->
            <div class="position-absolute align-items-center justify-content-center pt-3 pb-2 pe-3 ps-4 shadow text-white" 
                 style="top: 20px; right: -15px; border-radius: 20px 0 0 20px; z-index: 10; 
                        background-color: {{ ($transaction->status == 'success' || $transaction->status == 'settlement' || $transaction->status == 'capture') ? '#198754' : ($transaction->status == 'pending' ? '#ffc107' : '#dc3545') }}">
                <h5 class="mb-0 fw-bold">{{ strtoupper($transaction->status) }}</h5>
            </div>

            <div class="card-header bg-white p-4 border-bottom-secondary">
                <h4 class="fw-bold mb-1">Invoice / Receipt</h4>
                <p class="text-muted mb-0">Order: <code class="fs-6">{{ $transaction->order_id }}</code></p>
                <div class="text-muted small mt-1">Dibuat pada: {{ $transaction->created_at->format('d F Y, H:i:s') }}</div>
            </div>

            <div class="card-body p-4 p-md-5">
                <div class="row mb-5">
                    <div class="col-sm-6 mb-3 mb-sm-0">
                        <h6 class="text-muted text-uppercase mb-2">Dibagikan Kepada (Klien):</h6>
                        <h5 class="fw-bold text-primary mb-1">{{ $transaction->user->name ?? 'User Terhapus' }}</h5>
                        <div><a href="mailto:{{ $transaction->user->email ?? '' }}" class="text-decoration-none">{{ $transaction->user->email ?? '-' }}</a></div>
                        <div class="badge bg-light text-dark border px-2 mt-2">Daftar sejak: {{ $transaction->user->created_at->format('M Y') ?? '-' }}</div>
                    </div>
                    
                    <div class="col-sm-6 text-sm-end">
                        <h6 class="text-muted text-uppercase mb-2">Detail Mesin Tujuan:</h6>
                        <h5 class="fw-bold mb-1"><i class="bi bi-hdd-network-fill me-1"></i> {{ $transaction->subscription->device->name ?? 'Mesin Dihapus/Tidak Diketahui' }}</h5>
                        <div class="font-monospace text-muted mt-1">SN: {{ $transaction->subscription->device->cloud_id ?? '-' }}</div>
                    </div>
                </div>

                <div class="table-responsive mb-4">
                    <table class="table border text-start align-middle">
                        <thead class="table-light">
                            <tr>
                                <th class="py-3 ps-3">Deskripsi Tagihan</th>
                                <th class="text-end py-3 pe-3">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="py-3 ps-3">
                                    <div class="fw-bold">Perpanjangan API Fingerspot</div>
                                    <div class="text-muted small">Akses API Cloud untuk mesin {{ $transaction->subscription->device->name ?? '' }} selama {{ $transaction->amount / 50000 }} Bulan</div>
                                </td>
                                <td class="text-end fw-bold py-3 pe-3">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr class="table-light">
                                <td class="text-end fw-bold py-3">Total Pembayaran</td>
                                <td class="text-end border-start fw-bold fs-5 text-primary py-3 pe-3">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="row mt-5 p-4 bg-light rounded border border-light-subtle g-4">
                    <div class="col-12">
                        <h6 class="fw-bold border-bottom pb-2 mb-3">Informasi Tambahan Gateway (Midtrans)</h6>
                    </div>
                    
                    <div class="col-12 col-md-6 mb-3">
                        <div class="small text-muted text-uppercase mb-1">Mekanisme Pembayaran</div>
                        <div class="fw-medium text-dark"><i class="bi bi-credit-card mx-1"></i> {{ $transaction->payment_type ? strtoupper(str_replace('_', ' ', $transaction->payment_type)) : 'Menunggu Pilihan Payment' }}</div>
                    </div>
                    <div class="col-12 col-md-6 mb-3">
                        <div class="small text-muted text-uppercase mb-1">Payment / Gateway ID</div>
                        <div class="font-monospace text-dark">{{ $transaction->payment_token ?? '-' }}</div>
                    </div>
                    
                    @if($transaction->status == 'success' && $transaction->subscription)
                    <div class="col-12 border-top pt-3 mt-1">
                        <div class="alert alert-success d-flex align-items-center mb-0 border-success-subtle py-2">
                            <i class="bi bi-check-circle-fill fs-4 me-3"></i>
                            <div>Berdasarkan transaksi ini, Mesin / SN telah diperpanjang masa aktif API nya s/d <strong>{{ $transaction->subscription->expired_at->format('d F Y') }}</strong>.</div>
                        </div>
                    </div>
                    @endif
                </div>

            </div>
            <div class="card-footer bg-white text-center py-4 border-top-secondary">
                <button onclick="window.print()" class="btn btn-secondary rounded-pill px-4">
                    <i class="bi bi-printer me-2"></i> Cetak / Simpan PDF
                </button>
            </div>
        </div>
    </div>
</div>
@endsection

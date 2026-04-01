@extends('layouts.app')

@section('title', 'Selesaikan Pembayaran')

@push('styles')
    <!-- Pastikan Midtrans Snap JS Ter-load -->
    <script type="text/javascript"
            src="{{ config('fingerspot.midtrans.is_production') ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js' }}"
            data-client-key="{{ config('fingerspot.midtrans.client_key') }}"></script>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-8 col-lg-6">
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-white py-3 border-bottom-secondary text-center">
                <h5 class="mb-0 fw-bold">Detail Tagihan</h5>
                <p class="text-muted small mb-0 mt-1">Order ID: <code class="fw-bold">{{ $transaction->order_id }}</code></p>
            </div>
            
            <div class="card-body p-4 p-md-5">
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-muted fw-medium">Nama Mesin (Tujuan)</span>
                    <span class="fw-bold fs-5 text-end">{{ $device->name }} <br><span class="badge bg-light border text-dark fs-6 mt-1 font-monospace">{{ $device->cloud_id }}</span></span>
                </div>
                
                <div class="d-flex justify-content-between mb-4">
                    <span class="text-muted fw-medium">Paket Langganan API</span>
                    @php
                        // Calculate months by dividing amount by 50000
                        $months = $transaction->amount / 50000;
                    @endphp
                    <span class="fw-bold fs-5 text-end">{{ $months }} Bulan <br><span class="text-success small fw-normal d-block mt-1">Aktif hingga {{ $transaction->subscription->expired_at->format('d M Y') }}</span></span>
                </div>
                
                <hr class="border-secondary opacity-25 my-4">
                
                <div class="d-flex justify-content-between mb-4 align-items-center bg-light p-4 rounded border">
                    <span class="text-dark fw-bold fs-5">Total Tagihan</span>
                    <span class="fw-bold fs-3 text-primary">Rp {{ number_format($transaction->amount, 0, ',', '.') }}</span>
                </div>
                
                <div class="d-grid gap-2 mt-5">
                    <button class="btn btn-primary btn-lg rounded-pill fw-medium shadow-sm py-3" id="pay-button">
                        <i class="bi bi-wallet2 me-2"></i> Lanjutkan Pembayaran Online
                    </button>
                    <a href="{{ route('user.subscriptions.index') }}" class="btn btn-outline-secondary rounded-pill py-2 mt-2">Batal / Kembali</a>
                </div>
                
                <div class="text-center mt-5 text-muted small">
                    <p class="mb-1"><i class="bi bi-shield-lock-fill text-success"></i> Pembayaran aman, diproses oleh Midtrans Payment Gateway</p>
                    <div class="d-flex justify-content-center gap-3 mt-3 opacity-50 grayscale" style="filter: grayscale(100%);">
                        <i class="bi bi-credit-card-2-front-fill fs-3"></i>
                        <i class="bi bi-bank fs-3"></i>
                        <i class="bi bi-wallet-fill fs-3"></i>
                        <i class="bi bi-shop fs-3"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script type="text/javascript">
    document.getElementById('pay-button').onclick = function(){
        snap.pay('{{ $snapToken }}', {
            // Optional
            onSuccess: function(result){
                alert("Pembayaran Berhasil! Langganan diperpanjang.");
                window.location.href = "{{ route('user.subscriptions.index') }}";
            },
            // Optional
            onPending: function(result){
                alert("Menunggu pembayaran Anda diselesaikan.");
                window.location.href = "{{ route('user.subscriptions.index') }}";
            },
            // Optional
            onError: function(result){
                alert("Pembayaran Gagal: " + result.status_message);
            },
            onClose: function(){
                // user closed the popup without finishing the payment
                console.log('Customer closed the popup without finishing the payment');
            }
        });
    };
</script>
@endpush

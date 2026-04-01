@extends('layouts.app')

@section('title', 'Manajemen Shift Kerja')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-12 col-xl-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-plus-circle text-primary me-2"></i> Buat Master Shift Baru</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="{{ route('user.shifts.store') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="name" class="form-label fw-medium"><i class="bi bi-tag text-secondary me-1"></i> Nama Shift</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" placeholder="Pagi / Siang / Malam / Middle" required>
                    </div>

                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <label for="start_time" class="form-label fw-medium"><i class="bi bi-clock-history text-secondary me-1"></i> Jam Masuk</label>
                            <input type="time" class="form-control @error('start_time') is-invalid @enderror" id="start_time" name="start_time" required>
                        </div>
                        <div class="col-6">
                            <label for="end_time" class="form-label fw-medium"><i class="bi bi-clock-history text-secondary me-1"></i> Jam Pulang</label>
                            <input type="time" class="form-control @error('end_time') is-invalid @enderror" id="end_time" name="end_time" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="color" class="form-label fw-medium"><i class="bi bi-palette text-secondary me-1"></i> Label Warna</label>
                        <input type="color" class="form-control form-control-color w-100 @error('color') is-invalid @enderror" id="color" name="color" value="#0d6efd" title="Pilih Warna Highlight">
                        <div class="form-text mt-2 small">Warna ini akan digunakan untuk menandai shift pegawai di kalender/laporan.</div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 fw-medium">
                        Simpan Master Shift
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-12 col-xl-8">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Master Shift</h5>
                <a href="{{ route('user.shifts.assign.view') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-calendar-check me-1"></i> Tetapkan Shift Pegawai
                </a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Label</th>
                                <th>Nama Shift</th>
                                <th>Jam Masuk</th>
                                <th>Jam Pulang</th>
                                <th>Total Pegawai Bertugas (Hari Ini)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($shifts as $shift)
                                <tr>
                                    <td class="ps-4">
                                        <div style="width: 25px; height: 25px; border-radius: 5px; background-color: {{ $shift->color ?? '#ccc' }};" data-bs-toggle="tooltip" title="{{ $shift->color }}"></div>
                                    </td>
                                    <td><span class="fw-bold">{{ $shift->name }}</span></td>
                                    <td><span class="badge bg-light text-dark border"><i class="bi bi-box-arrow-in-right text-success me-1"></i>{{ date('H:i', strtotime($shift->start_time)) }}</span></td>
                                    <td><span class="badge bg-light text-dark border"><i class="bi bi-box-arrow-left text-danger me-1"></i>{{ date('H:i', strtotime($shift->end_time)) }}</span></td>
                                    <td>
                                        @php
                                            $todaysCount = $shift->employees()->where('date', date('Y-m-d'))->count();
                                        @endphp
                                        @if($todaysCount > 0)
                                            <span class="badge bg-primary rounded-pill px-3">{{ $todaysCount }} Orang</span>
                                        @else
                                            <span class="text-muted small italic">Tidak ada</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-muted mb-3">
                                            <i class="bi bi-calendar-x fs-1"></i>
                                        </div>
                                        <h5>Belum ada data shift</h5>
                                        <p class="text-muted mb-0">Buat tipe shift pertama Anda menggunakan form disamping kiri.</p>
                                    </td>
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

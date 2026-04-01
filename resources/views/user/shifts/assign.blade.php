@extends('layouts.app')

@section('title', 'Tetapkan Shift Pegawai')

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white py-3">
                <div class="d-flex align-items-center">
                    <a href="{{ route('user.shifts.index') }}" class="btn btn-sm btn-light border me-3"><i class="bi bi-arrow-left"></i> Kembali</a>
                    <h5 class="mb-0 fw-bold">Penjadwalan Karyawan</h5>
                </div>
            </div>
            
            <div class="card-body p-4">
                <div class="alert alert-primary bg-primary-subtle text-primary-emphasis border-primary-subtle d-flex align-items-start mb-4">
                    <i class="bi bi-calendar-week-fill fs-4 me-3 mt-1"></i>
                    <div>
                        <strong>Info Sinkronisasi:</strong>
                        <p class="mb-0 mt-1 small">Fingerspot memiliki fitur shift internal di mesin atau via app revo. Penugasan di sini berguna untuk analisa pelaporan khusus di sistem web ini (membandingkan log aktual vs jadwal).</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('user.shifts.assign.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label for="employee_id" class="form-label fw-medium"><i class="bi bi-person text-secondary me-1"></i> Pilih Pegawai <span class="text-danger">*</span></label>
                        <select class="form-select form-select-lg @error('employee_id') is-invalid @enderror" id="employee_id" name="employee_id" required autofocus>
                            <option value="">-- Pilih Karyawan --</option>
                            @foreach($employees as $employee)
                                <option value="{{ $employee->id }}" {{ old('employee_id') == $employee->id ? 'selected' : '' }}>{{ $employee->name }} (PIN: {{ $employee->pin }} | Mesin: {{ $employee->device->name }})</option>
                            @endforeach
                        </select>
                        @error('employee_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-4 mb-4">
                        <div class="col-12 col-md-6">
                            <label for="shift_id" class="form-label fw-medium"><i class="bi bi-clock text-secondary me-1"></i> Tipe Shift Kerja <span class="text-danger">*</span></label>
                            <select class="form-select form-select-lg @error('shift_id') is-invalid @enderror" id="shift_id" name="shift_id" required>
                                <option value="">-- Pilih Opsi Shift --</option>
                                @foreach($shifts as $shift)
                                    <option value="{{ $shift->id }}" {{ old('shift_id') == $shift->id ? 'selected' : '' }}>
                                        {{ $shift->name }} ({{ date('H:i', strtotime($shift->start_time)) }} - {{ date('H:i', strtotime($shift->end_time)) }})
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">Berdasarkan data master shift yang Anda buat.</div>
                            @error('shift_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="col-12 col-md-6">
                            <label for="date" class="form-label fw-medium"><i class="bi bi-calendar-event text-secondary me-1"></i> Tanggal Penugasan <span class="text-danger">*</span></label>
                            <input type="date" class="form-control form-control-lg @error('date') is-invalid @enderror" id="date" name="date" value="{{ old('date', date('Y-m-d')) }}" required>
                            @error('date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="d-grid mt-5">
                        <button type="submit" class="btn btn-primary btn-lg rounded-pill fw-medium shadow-sm">
                            <i class="bi bi-check2-circle me-2"></i> Konfirmasi Penugasan Shift
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

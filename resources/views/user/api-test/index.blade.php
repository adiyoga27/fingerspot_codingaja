@extends('layouts.app')

@section('title', 'API Tester Interaktif')

@section('content')
<div class="row">
    <div class="col-12 col-xl-5 mb-4">
        <div class="card shadow-sm border-0 h-100">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-terminal text-primary me-2"></i> Parameter Request API</h5>
            </div>
            <div class="card-body">
                <form id="apiForm" onsubmit="submitApiRequest(event)">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="device_id" class="form-label fw-medium">Pilih Mesin (Serial Number)</label>
                        <select class="form-select" id="device_id" name="device_id" required>
                            <option value="" disabled selected>-- Pilih Mesin --</option>
                            @foreach($devices as $device)
                                <option value="{{ $device->id }}" {{ request('device_id') == $device->id ? 'selected' : '' }}>
                                    {{ $device->name }} ({{ $device->cloud_id }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="endpoint" class="form-label fw-medium">Pilih Endpoint API</label>
                        <select class="form-select border-primary bg-primary bg-opacity-10 text-primary fw-medium" id="endpoint" name="endpoint" required onchange="toggleFields()">
                            <option value="get_attlog">Get Attendance Log (Data Absensi)</option>
                            <option value="get_userinfo">Get User Info (Data Pegawai)</option>
                            <option value="set_userinfo">Set User Info (Tambah/Edit Pegawai)</option>
                            <option value="delete_userinfo">Delete User Info (Hapus Pegawai)</option>
                            <option value="get_all_pin">Get All PINs (Daftar ID Pegawai)</option>
                            <option value="set_time">Set Time (Sinkronisasi Waktu)</option>
                            <option value="reg_online">Reg Online (Registrasi Jari Realtime)</option>
                            <option value="restart_device">Restart Device (Reboot Mesin)</option>
                            <option value="get_device">Get Device Info (Status Mesin)</option>
                        </select>
                    </div>

                    <hr class="text-secondary opacity-25">

                    <!-- Dynamic Fields Container -->
                    <div id="dynamic-fields">
                        
                        <!-- Date Range Fields -->
                        <div id="field-date" class="api-params">
                            <h6 class="text-muted mb-3 fs-6 small text-uppercase fw-bold">Parameter get_attlog</h6>
                            <div class="row g-2 mb-3">
                                <div class="col-6">
                                    <label class="form-label small fw-medium">Start Date</label>
                                    <input type="date" class="form-control" name="start_date" id="start_date">
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-medium">End Date</label>
                                    <input type="date" class="form-control" name="end_date" id="end_date">
                                </div>
                            </div>
                        </div>

                        <!-- PIN Field -->
                        <div id="field-pin" class="api-params" style="display:none;">
                            <h6 class="text-muted mb-3 fs-6 small text-uppercase fw-bold" id="pin-param-title">Parameter PIN</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-medium">PIN Pegawai</label>
                                <input type="text" class="form-control" name="pin" id="pin" placeholder="Contoh: 123">
                            </div>
                        </div>
                        
                        <!-- User Info Fields -->
                        <div id="field-userinfo" class="api-params" style="display:none;">
                            <h6 class="text-muted mb-3 fs-6 small text-uppercase fw-bold">Data Pegawai (set_userinfo)</h6>
                            <div class="mb-2">
                                <label class="form-label small fw-medium">Nama Pegawai</label>
                                <input type="text" class="form-control" name="name" id="name" placeholder="Nama Lengkap">
                            </div>
                            <div class="row g-2 mb-2">
                                <div class="col-6">
                                    <label class="form-label small fw-medium">Hak Akses</label>
                                    <select class="form-select" name="privilege" id="privilege">
                                        <option value="0">Pegawai (0)</option>
                                        <option value="1">Admin (1)</option>
                                    </select>
                                </div>
                                <div class="col-6">
                                    <label class="form-label small fw-medium">Password (Opsional)</label>
                                    <input type="text" class="form-control" name="password" id="password">
                                </div>
                            </div>
                        </div>
                        
                        <!-- Reg Online Fields -->
                        <div id="field-regonline" class="api-params" style="display:none;">
                            <h6 class="text-muted mb-3 fs-6 small text-uppercase fw-bold">Parameter reg_online</h6>
                            <div class="mb-3">
                                <label class="form-label small fw-medium">Metode Verifikasi</label>
                                <select class="form-select" name="verification" id="verification">
                                    <option value="1">Sidik Jari (1)</option>
                                    <option value="2">Wajah (2)</option>
                                    <option value="3">Kartu RFID (3)</option>
                                    <option value="4">Telapak Tangan (4)</option>
                                </select>
                                <div class="form-text mt-2 small text-muted">Aksi ini akan memerintahkan mesin untuk meminta pendaftaran dari pegawai dengan PIN yang bersangkutan secara real-time.</div>
                            </div>
                        </div>

                    </div>

                    <div class="d-grid mt-4">
                        <button type="submit" class="btn btn-primary btn-lg" id="btnSubmit">
                            <i class="bi bi-send-fill me-2"></i> Send API Request
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- JSON Response Panel -->
    <div class="col-12 col-xl-7">
        <div class="card shadow-sm border-0 h-100 bg-dark text-white" data-bs-theme="dark">
            <div class="card-header border-secondary border-opacity-50 py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold"><i class="bi bi-code-slash text-success me-2"></i> Response payload</h5>
                <span class="badge bg-secondary" id="responseStatus">Menunggu Request...</span>
            </div>
            <div class="card-body p-0 position-relative">
                <div id="loadingOverlay" class="position-absolute w-100 h-100 d-flex flex-column justify-content-center align-items-center bg-dark bg-opacity-75 z-1" style="display: none !important;">
                    <div class="spinner-border text-success" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="mt-3 text-success fw-medium">Device Sedang Merespons...</p>
                </div>
                <pre class="m-0 p-4 h-100 overflow-auto" id="jsonResponse" style="max-height: 600px; font-family: 'Courier New', Courier, monospace; font-size: 14px; color: #a1ef8c;">{
  "status": "ready",
  "message": "Pilih endpoint dan klik SEND API REQUEST"
}</pre>
            </div>
            <div class="card-footer border-secondary border-opacity-50 py-2">
                <button class="btn btn-sm btn-outline-secondary" onclick="copyResponse()"><i class="bi bi-clipboard me-1"></i> Copy Response</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function toggleFields() {
        const endpoint = document.getElementById('endpoint').value;
        const formParams = document.querySelectorAll('.api-params');
        
        // Hide all fields first
        formParams.forEach(el => el.style.display = 'none');
        
        // Show based on the current endpoint
        switch(endpoint) {
            case 'get_attlog':
                document.getElementById('field-date').style.display = 'block';
                break;
            case 'get_userinfo':
            case 'delete_userinfo':
                document.getElementById('pin-param-title').innerText = 'Parameter ' + endpoint;
                document.getElementById('field-pin').style.display = 'block';
                break;
            case 'set_userinfo':
                document.getElementById('pin-param-title').innerText = 'Parameter PIN User';
                document.getElementById('field-pin').style.display = 'block';
                document.getElementById('field-userinfo').style.display = 'block';
                break;
            case 'reg_online':
                document.getElementById('pin-param-title').innerText = 'Daftarkan Untuk PIN';
                document.getElementById('field-pin').style.display = 'block';
                document.getElementById('field-regonline').style.display = 'block';
                break;
            // The rest don't need additional params
        }
    }

    // Initialize fields
    toggleFields();
    
    // Set default date to today for attlog
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('start_date').value = today;
    document.getElementById('end_date').value = today;

    async function submitApiRequest(e) {
        e.preventDefault();
        
        const form = document.getElementById('apiForm');
        const formData = new FormData(form);
        const submitBtn = document.getElementById('btnSubmit');
        const loading = document.getElementById('loadingOverlay');
        const responsePre = document.getElementById('jsonResponse');
        const statusBadge = document.getElementById('responseStatus');

        // Validation for required dropdown
        if(!formData.get('device_id')) {
            alert("Harap pilih mesin / device id terlebih dahulu");
            return;
        }

        // Basic form UI changes
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Sending...';
        loading.style.setProperty('display', 'flex', 'important');
        statusBadge.className = 'badge bg-warning text-dark';
        statusBadge.innerText = 'Connecting...';
        
        try {
            const res = await fetch('{{ route('user.api-test.submit') }}', {
                method: 'POST',
                body: formData,
                headers: {
                    'Accept': 'application/json'
                }
            });

            const json = await res.json();
            console.log(json);

            responsePre.textContent = JSON.stringify(json, null, 2);
            
            if (res.ok && json.success !== false) {
                statusBadge.className = 'badge bg-success';
                statusBadge.innerText = '200 OK / SUCCESS';
            } else {
                statusBadge.className = 'badge bg-danger';
                statusBadge.innerText = res.status + ' ERROR';
            }

        } catch (error) {
            console.error('Fetch Error:', error);
            responsePre.textContent = "Error Network/Server: " + error.message;
            statusBadge.className = 'badge bg-danger';
            statusBadge.innerText = 'NETWORK ERROR';
        } finally {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="bi bi-send-fill me-2"></i> Send API Request';
            loading.style.setProperty('display', 'none', 'important');
        }
    }

    function copyResponse() {
        const text = document.getElementById('jsonResponse').textContent;
        navigator.clipboard.writeText(text).then(() => {
            alert("Response JSON copied to clipboard!");
        });
    }
</script>
@endpush

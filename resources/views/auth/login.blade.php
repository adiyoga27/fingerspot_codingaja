<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Fingerspot Manager</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; background: #f8f9fa; display: flex; align-items: center; justify-content: center; min-height: 100vh; }
        .login-card { border: none; border-radius: 1rem; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); overflow: hidden; max-width: 900px; width: 100%; }
        .login-bg { background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%); color: white; padding: 3rem; display: flex; flex-direction: column; justify-content: center; }
        .form-control { padding: 0.75rem 1rem; border-radius: 0.5rem; }
        .btn-primary { padding: 0.75rem 1rem; border-radius: 0.5rem; font-weight: 500; }
    </style>
</head>
<body>

<div class="container">
    <div class="card login-card mx-auto">
        <div class="row g-0">
            <div class="col-md-6 d-none d-md-flex login-bg text-center">
                <i class="bi bi-fingerprint display-1 mb-4"></i>
                <h2 class="fw-bold mb-3">Fingerspot Manager</h2>
                <p class="lead opacity-75">Kelola mesin absensi, pegawai, dan pantau kehadiran dengan mudah dari satu dashboard.</p>
            </div>
            <div class="col-md-6 p-4 p-md-5 bg-white">
                <div class="text-center d-md-none mb-4">
                    <i class="bi bi-fingerprint text-primary fs-1"></i>
                    <h3 class="fw-bold mt-2">FS Manager</h3>
                </div>
                
                <h4 class="fw-bold mb-1">Selamat Datang Kembali</h4>
                <p class="text-muted mb-4">Silahkan login ke akun Anda.</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label fw-medium">Email Address</label>
                        <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="name@company.com">
                        @error('email')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <div class="d-flex justify-content-between">
                            <label for="password" class="form-label fw-medium">Password</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="text-decoration-none small">Lupa password?</a>
                            @endif
                        </div>
                        <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="••••••••">
                        @error('password')
                            <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                        @enderror
                    </div>

                    <div class="mb-4 form-check">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">Ingat Saya</label>
                    </div>

                    <div class="d-grid mb-4">
                        <button type="submit" class="btn btn-primary btn-lg">Login</button>
                    </div>
                    
                    <div class="text-center text-muted">
                        Belum punya akun? <a href="{{ route('register') }}" class="text-decoration-none fw-medium">Daftar sekarang</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

</body>
</html>

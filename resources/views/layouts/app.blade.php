<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') | {{ config('app.name', 'Fingerspot Manager') }}</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Bootstrap CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #1a1d20; color: #fff; box-shadow: 2px 0 5px rgba(0,0,0,0.1); }
        .sidebar .nav-link { color: #adb5bd; padding: 0.8rem 1rem; border-radius: 0.375rem; margin-bottom: 0.2rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: rgba(255,255,255,0.1); }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .navbar-top { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
        .main-content { padding: 20px; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); border-radius: 0.5rem; }
        .card-header { background-color: #fff; border-bottom: 1px solid rgba(0,0,0,0.05); font-weight: 600; }
        .brand-logo { font-size: 1.25rem; font-weight: 700; color: #fff; text-decoration: none; padding: 1.5rem 1rem; display: block; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1rem; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar d-none d-md-block">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="{{ route('home') }}" class="brand-logo w-100 text-center text-sm-start">
                        <i class="bi bi-fingerprint text-primary fs-3 align-middle me-2"></i> 
                        <span class="d-none d-sm-inline">FS Manager</span>
                    </a>
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100" id="menu">
                        <li class="nav-item w-100">
                            <a href="{{ route('user.dashboard') }}" class="nav-link align-middle {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                                <i class="bi bi-speedometer2"></i> <span class="ms-1 d-none d-sm-inline">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.devices.index') }}" class="nav-link align-middle {{ request()->routeIs('user.devices.*') ? 'active' : '' }}">
                                <i class="bi bi-hdd-network"></i> <span class="ms-1 d-none d-sm-inline">Serial Number</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.attendance.index') }}" class="nav-link align-middle {{ request()->routeIs('user.attendance.*') ? 'active' : '' }}">
                                <i class="bi bi-calendar-check"></i> <span class="ms-1 d-none d-sm-inline">Data Absensi</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.employees.index') }}" class="nav-link align-middle {{ request()->routeIs('user.employees.*') ? 'active' : '' }}">
                                <i class="bi bi-people"></i> <span class="ms-1 d-none d-sm-inline">Pegawai</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.shifts.index') }}" class="nav-link align-middle {{ request()->routeIs('user.shifts.*') ? 'active' : '' }}">
                                <i class="bi bi-clock-history"></i> <span class="ms-1 d-none d-sm-inline">Manajemen Shift</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.api-test.index') }}" class="nav-link align-middle {{ request()->routeIs('user.api-test.*') ? 'active' : '' }}">
                                <i class="bi bi-terminal"></i> <span class="ms-1 d-none d-sm-inline">Test API</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('user.subscriptions.index') }}" class="nav-link align-middle {{ request()->routeIs('user.subscriptions.*') ? 'active' : '' }}">
                                <i class="bi bi-credit-card"></i> <span class="ms-1 d-none d-sm-inline">Langganan</span>
                            </a>
                        </li>
                        
                        @if(auth()->user()->isSuperadmin())
                        <li class="nav-item w-100 mt-4">
                            <span class="text-uppercase text-muted small fw-bold px-3">Admin Panel</span>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link align-middle text-warning">
                                <i class="bi bi-shield-lock"></i> <span class="ms-1 d-none d-sm-inline">Super Admin Mode</span>
                            </a>
                        </li>
                        @endif
                    </ul>
                    <hr class="w-100 border-secondary">
                    <div class="dropdown pb-4 w-100">
                        <a href="#" class="d-flex align-items-center text-white text-decoration-none dropdown-toggle px-3" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://ui-avatars.com/api/?name={{ urlencode(auth()->user()->name) }}&background=0d6efd&color=fff" alt="hugenerd" width="30" height="30" class="rounded-circle">
                            <span class="d-none d-sm-inline mx-2">{{ auth()->user()->name }}</span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-dark text-small shadow" aria-labelledby="dropdownUser">
                            <li><a class="dropdown-item" href="#">Profile Settings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form action="{{ route('logout') }}" method="POST" class="d-inline">
                                    @csrf
                                    <button class="dropdown-item text-danger" type="submit">Sign out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col d-flex flex-column h-sm-100">
                <nav class="navbar navbar-expand-lg navbar-top px-4 py-3">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <h4 class="m-0 fw-bold text-dark">@yield('title')</h4>
                        <div>
                            <button class="btn btn-outline-secondary d-md-none me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebarOffcanvas">
                                <i class="bi bi-list"></i>
                            </button>
                        </div>
                    </div>
                </nav>

                <main class="main-content flex-grow-1 overflow-auto">
                    @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif
                    
                    @if(session('error'))
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <ul class="mb-0">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                    @yield('content')
                </main>
                
                <footer class="bg-white py-3 px-4 border-top mt-auto text-muted small text-center text-sm-start d-flex justify-content-between">
                    <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
                    <span>Powered by Fingerspot Developer API</span>
                </footer>
            </div>
        </div>
    </div>

    <!-- Mobile Sidebar Offcanvas -->
    <div class="offcanvas offcanvas-start text-bg-dark" tabindex="-1" id="sidebarOffcanvas">
        <div class="offcanvas-header border-bottom border-secondary">
            <h5 class="offcanvas-title"><i class="bi bi-fingerprint text-primary me-2"></i> FS Manager</h5>
            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body p-0">
            <!-- Copy menu items from main sidebar for mobile -->
            <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100 p-3">
                <li class="nav-item w-100">
                    <a href="{{ route('user.dashboard') }}" class="nav-link align-middle text-white">
                        <i class="bi bi-speedometer2"></i> <span class="ms-1">Dashboard</span>
                    </a>
                </li>
                <!-- Add other links similarly -->
            </ul>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @stack('scripts')
</body>
</html>

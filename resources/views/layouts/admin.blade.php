<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-bs-theme="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard') | {{ config('app.name', 'Fingerspot Manager') }}</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    
    <style>
        body { font-family: 'Inter', sans-serif; background-color: #f8f9fa; }
        .sidebar { min-height: 100vh; background-color: #2c3e50; color: #fff; }
        .sidebar .nav-link { color: #ecf0f1; padding: 0.8rem 1rem; border-radius: 0.375rem; margin-bottom: 0.2rem; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background-color: #34495e; }
        .sidebar .nav-link i { margin-right: 10px; width: 20px; text-align: center; }
        .navbar-top { background-color: #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.04); }
        .main-content { padding: 20px; }
        .card { border: none; box-shadow: 0 0.125rem 0.25rem rgba(0,0,0,0.075); border-radius: 0.5rem; }
        .card-header { background-color: #fff; border-bottom: 1px solid rgba(0,0,0,0.05); font-weight: 600; }
        .brand-logo { font-size: 1.25rem; font-weight: 700; color: #fff; text-decoration: none; padding: 1.5rem 1rem; display: block; border-bottom: 1px solid rgba(255,255,255,0.1); margin-bottom: 1rem; }
    </style>
    @stack('styles')
</head>
<body class="bg-light">
    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar -->
            <div class="col-auto col-md-3 col-xl-2 px-sm-2 px-0 sidebar d-none d-md-block shadow-sm">
                <div class="d-flex flex-column align-items-center align-items-sm-start px-3 pt-2 text-white min-vh-100">
                    <a href="{{ route('admin.dashboard') }}" class="brand-logo w-100 text-center text-sm-start">
                        <i class="bi bi-shield-lock-fill text-warning fs-3 align-middle me-2"></i> 
                        <span class="d-none d-sm-inline">Admin Panel</span>
                    </a>
                    
                    <ul class="nav nav-pills flex-column mb-sm-auto mb-0 align-items-center align-items-sm-start w-100" id="menu">
                        <li class="nav-item w-100">
                            <a href="{{ route('admin.dashboard') }}" class="nav-link align-middle {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                                <i class="bi bi-speedometer2"></i> <span class="ms-1 d-none d-sm-inline">Dashboard</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('admin.users.index') }}" class="nav-link align-middle {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                                <i class="bi bi-people"></i> <span class="ms-1 d-none d-sm-inline">Manajemen User</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('admin.devices.index') }}" class="nav-link align-middle {{ request()->routeIs('admin.devices.*') ? 'active' : '' }}">
                                <i class="bi bi-hdd-network"></i> <span class="ms-1 d-none d-sm-inline">Serial Number</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('admin.transactions.index') }}" class="nav-link align-middle {{ request()->routeIs('admin.transactions.*') ? 'active' : '' }}">
                                <i class="bi bi-receipt"></i> <span class="ms-1 d-none d-sm-inline">Data Transaksi</span>
                            </a>
                        </li>
                        <li class="nav-item w-100">
                            <a href="{{ route('admin.subscriptions.index') }}" class="nav-link align-middle {{ request()->routeIs('admin.subscriptions.*') ? 'active' : '' }}">
                                <i class="bi bi-star"></i> <span class="ms-1 d-none d-sm-inline">Data Langganan</span>
                            </a>
                        </li>
                        
                        <li class="nav-item w-100 mt-4 border-top border-secondary pt-3">
                            <a href="{{ route('user.dashboard') }}" class="nav-link align-middle text-info">
                                <i class="bi bi-box-arrow-left"></i> <span class="ms-1 d-none d-sm-inline">Kembali ke App</span>
                            </a>
                        </li>
                    </ul>
                    
                    <div class="pb-4 w-100 mt-auto">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline w-100">
                            @csrf
                            <button class="btn btn-outline-light w-100 text-start" type="submit">
                                <i class="bi bi-power me-2"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col d-flex flex-column h-sm-100 bg-light">
                <nav class="navbar navbar-expand-lg navbar-top px-4 py-3 bg-white">
                    <div class="d-flex w-100 justify-content-between align-items-center">
                        <h4 class="m-0 fw-bold text-dark">@yield('title')</h4>
                        <div>
                            <span class="text-muted fw-medium me-3"><i class="bi bi-person-circle"></i> {{ auth()->user()->name }} (Admin)</span>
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

                    @yield('content')
                </main>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    @stack('scripts')
</body>
</html>

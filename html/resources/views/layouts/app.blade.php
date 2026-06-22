<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - PBJ End-to-End</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.2/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        #sidebar-wrapper { min-height: 100vh; width: 260px; }
        .sidebar-heading { font-size: 1.1rem; font-weight: bold; }
        .list-group-item { border: none; padding: 0.6rem 1.2rem; }
        .list-group-item:hover { background-color: rgba(255,255,255,0.1) !important; }
        .list-group-item.active { background-color: #0d6efd !important; }
        .list-group-item .collapse .list-group-item { padding-left: 2.5rem; }
        #page-content-wrapper { min-width: 0; width: 100%; }
        .navbar { padding: 0.75rem 1.5rem; }
        .card { border-radius: 0.5rem; }
        .progress { border-radius: 0.25rem; }
    </style>
    @stack('styles')
</head>
<body>
    <div class="d-flex">
        {{-- Sidebar --}}
        <nav class="bg-dark text-white" id="sidebar-wrapper">
            <div class="sidebar-heading p-3 border-bottom border-secondary">
                <a href="{{ route('dashboard') }}" class="text-white text-decoration-none">
                    <i class="bi bi-box-seam me-2"></i>
                    <span>PBJ End-to-End</span>
                </a>
            </div>
            <div class="list-group list-group-flush">
                <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
                <a href="{{ route('packages.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('packages.*') ? 'active' : '' }}">
                    <i class="bi bi-box me-2"></i> Paket Pengadaan
                </a>
                <a href="{{ route('master.units.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('master.units*') ? 'active' : '' }}">
                    <i class="bi bi-building me-2"></i> Unit Kerja
                </a>
                <a href="{{ route('master.officials.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('master.officials*') ? 'active' : '' }}">
                    <i class="bi bi-person-badge me-2"></i> Pejabat
                </a>
                <a href="{{ route('master.vendors.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('master.vendors*') ? 'active' : '' }}">
                    <i class="bi bi-shop me-2"></i> Vendor
                </a>
                <a href="{{ route('workflow.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('workflow.*') ? 'active' : '' }}">
                    <i class="bi bi-diagram-3 me-2"></i> Workflow
                </a>
                <a href="{{ route('documents.index') }}" class="list-group-item list-group-item-action bg-dark text-white {{ request()->routeIs('documents.*') ? 'active' : '' }}">
                    <i class="bi bi-folder me-2"></i> Dokumen
                </a>
            </div>
        </nav>

        {{-- Page Content --}}
        <div id="page-content-wrapper" class="w-100">
            <nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom shadow-sm">
                <div class="container-fluid">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                                <i class="bi bi-person-circle me-1"></i> {{ session('user_name', 'User') }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li>
                                    <form action="{{ url('logout') }}" method="POST">
                                        {{ csrf_token() }}
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </nav>

            <main class="container-fluid py-3">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show">
                        <i class="bi bi-exclamation-circle me-2"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @yield('content')
            </main>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>

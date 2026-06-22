@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-speedometer2 me-2"></i>Dashboard PBJ End-to-End</h4>
    <span class="text-muted">{{ now()->format('d F Y') }}</span>
</div>

{{-- Stats Cards --}}
<div class="row mb-4">
    @php
        $pdo = new PDO('sqlite:' . base_path('database/database.sqlite'));
        $totalPackages = $pdo->query('SELECT COUNT(*) FROM procurement_packages')->fetchColumn();
        $activePackages = $pdo->query("SELECT COUNT(*) FROM procurement_packages WHERE status = 'ACTIVE'")->fetchColumn();
        $completedPackages = $pdo->query("SELECT COUNT(*) FROM procurement_packages WHERE status = 'COMPLETED'")->fetchColumn();
        $totalVendors = $pdo->query('SELECT COUNT(*) FROM vendors')->fetchColumn();
    @endphp
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-primary border-start border-4 shadow-sm h-100">
            <div class="card-body py-3 px-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Total Paket</small>
                        <h4 class="mb-0">{{ $totalPackages }}</h4>
                    </div>
                    <i class="bi bi-box fs-1 text-primary opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-info border-start border-4 shadow-sm h-100">
            <div class="card-body py-3 px-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Sedang Berjalan</small>
                        <h4 class="mb-0">{{ $activePackages }}</h4>
                    </div>
                    <i class="bi bi-arrow-repeat fs-1 text-info opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-success border-start border-4 shadow-sm h-100">
            <div class="card-body py-3 px-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Selesai</small>
                        <h4 class="mb-0">{{ $completedPackages }}</h4>
                    </div>
                    <i class="bi bi-check-circle fs-1 text-success opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="card border-warning border-start border-4 shadow-sm h-100">
            <div class="card-body py-3 px-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">Vendor</small>
                        <h4 class="mb-0">{{ $totalVendors }}</h4>
                    </div>
                    <i class="bi bi-shop fs-1 text-warning opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    {{-- Paket Terbaru --}}
    <div class="col-lg-8 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3 d-flex justify-content-between align-items-center">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Paket Terbaru</h6>
                <a href="{{ route('packages.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr><th>Kode</th><th>Nama</th><th>Metode</th><th>Status</th></tr>
                        </thead>
                        <tbody>
                            @php
                                $recentPackages = $pdo->query('SELECT p.*, m.short_name as method_short FROM procurement_packages p LEFT JOIN procurement_methods m ON p.procurement_method_id = m.id ORDER BY p.created_at DESC LIMIT 5')->fetchAll(PDO::FETCH_ASSOC);
                            @endphp
                            @forelse($recentPackages as $package)
                            <tr>
                                <td><a href="{{ route('packages.show', $package['id']) }}">{{ $package['kode'] }}</a></td>
                                <td>{{ Str::limit($package['name'], 40) }}</td>
                                <td><span class="badge bg-info">{{ $package['method_short'] ?? '-' }}</span></td>
                                <td><span class="badge bg-secondary">{{ $package['status'] }}</span></td>
                            </tr>
                            @empty
                            <tr><td colspan="4" class="text-center text-muted">Belum ada paket</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Quick Actions --}}
    <div class="col-lg-4 mb-4">
        <div class="card shadow-sm">
            <div class="card-header py-3">
                <h6 class="m-0 fw-bold text-primary"><i class="bi bi-lightning me-2"></i>Quick Actions</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('packages.create') }}" class="btn btn-outline-primary">
                        <i class="bi bi-plus-circle me-1"></i> Buat Paket Baru
                    </a>
                    <a href="{{ route('master.vendors.create') }}" class="btn btn-outline-success">
                        <i class="bi bi-shop me-1"></i> Tambah Vendor
                    </a>
                    <a href="{{ route('master.units.create') }}" class="btn btn-outline-info">
                        <i class="bi bi-building me-1"></i> Tambah Unit Kerja
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

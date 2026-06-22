@extends('layouts.app')

@section('title', 'Paket Pengadaan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Paket Pengadaan</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-box me-2"></i>Paket Pengadaan</h4>
    <a href="{{ route('packages.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Buat Paket Baru
    </a>
</div>

{{-- Stats --}}
<div class="row mb-4">
    @php
        $stats = [
            ['label' => 'Total', 'value' => \App\Models\ProcurementPackage::count(), 'color' => 'primary', 'icon' => 'bi-box'],
            ['label' => 'Draft', 'value' => \App\Models\ProcurementPackage::where('status', 'DRAFT')->count(), 'color' => 'secondary', 'icon' => 'bi-file-earmark'],
            ['label' => 'Berjalan', 'value' => \App\Models\ProcurementPackage::where('status', 'ACTIVE')->count(), 'color' => 'info', 'icon' => 'bi-arrow-repeat'],
            ['label' => 'Selesai', 'value' => \App\Models\ProcurementPackage::where('status', 'COMPLETED')->count(), 'color' => 'success', 'icon' => 'bi-check-circle'],
        ];
    @endphp
    @foreach($stats as $stat)
    <div class="col">
        <div class="card border-{{ $stat['color'] }} border-start border-4 shadow-sm h-100">
            <div class="card-body py-2 px-3">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-muted">{{ $stat['label'] }}</small>
                        <h5 class="mb-0">{{ $stat['value'] }}</h5>
                    </div>
                    <i class="bi {{ $stat['icon'] }} fs-3 text-{{ $stat['color'] }} opacity-50"></i>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>

{{-- Table --}}
<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="150">Kode</th>
                        <th>Nama Paket</th>
                        <th width="100">Metode</th>
                        <th width="120">PAGU</th>
                        <th width="100">Status</th>
                        <th width="100">Progress</th>
                        <th width="100">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($packages as $package)
                    <tr>
                        <td><a href="{{ route('packages.show', $package) }}" class="text-decoration-none fw-medium">{{ $package->kode }}</a></td>
                        <td>
                            <a href="{{ route('packages.show', $package) }}" class="text-decoration-none">{{ Str::limit($package->name, 50) }}</a>
                            <br><small class="text-muted">{{ $package->organizationalUnit->name ?? '-' }}</small>
                        </td>
                        <td><span class="badge bg-info">{{ $package->method->short_name ?? '-' }}</span></td>
                        <td class="text-end"><small>{{ 'Rp ' . number_format(($package->pagu_amount ?? 0) / 1000000, 0, ',', '.') }} jt</small></td>
                        <td><span class="badge bg-{{ $package->status === 'COMPLETED' ? 'success' : ($package->status === 'ACTIVE' ? 'primary' : ($package->status === 'PENDING_APPROVAL' ? 'warning' : 'secondary')) }}">{{ $package->status }}</span></td>
                        <td>
                            <div class="progress" style="height: 20px;">
                                <div class="progress-bar bg-{{ ($package->workflow_progress ?? 0) == 100 ? 'success' : 'primary' }}" style="width: {{ $package->workflow_progress ?? 0 }}%">{{ $package->workflow_progress ?? 0 }}%</div>
                            </div>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('packages.show', $package) }}" class="btn btn-outline-info" title="Detail"><i class="bi bi-eye"></i></a>
                                @if($package->status === 'DRAFT')
                                    <a href="{{ route('packages.edit', $package) }}" class="btn btn-outline-warning" title="Edit"><i class="bi bi-pencil"></i></a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" class="text-center text-muted py-5"><i class="bi bi-inbox fs-1 d-block mb-2"></i>Belum ada paket pengadaan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-3">{{ $packages->links() }}</div>
    </div>
</div>
@endsection

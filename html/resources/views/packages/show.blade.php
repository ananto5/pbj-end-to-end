@extends('layouts.app')

@section('title', $package->kode)

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">Paket Pengadaan</a></li>
    <li class="breadcrumb-item active">{{ $package->kode }}</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-start mb-4">
    <div>
        <h4 class="mb-1">{{ $package->name }}</h4>
        <p class="text-muted mb-0">
            <span class="badge bg-secondary">{{ $package->kode }}</span>
            <span class="badge bg-{{ $package->status === 'COMPLETED' ? 'success' : ($package->status === 'ACTIVE' ? 'primary' : ($package->status === 'PENDING_APPROVAL' ? 'warning' : 'secondary')) }}">{{ $package->status }}</span>
            <span class="badge bg-info">{{ $package->method->short_name ?? '-' }}</span>
        </p>
    </div>
    <div class="btn-group">
        @if($package->status === 'DRAFT')
            <a href="{{ route('packages.edit', $package) }}" class="btn btn-warning"><i class="bi bi-pencil me-1"></i> Edit</a>
            <form action="{{ route('packages.submit', $package) }}" method="POST" class="d-inline">
                @csrf
                <button type="submit" class="btn btn-success" onclick="return confirm('Ajukan paket ini?')"><i class="bi bi-send me-1"></i> Ajukan</button>
            </form>
        @endif
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        {{-- Info Paket --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Paket</h6></div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><td width="150">Kode</td><td><strong>{{ $package->kode }}</strong></td></tr>
                    <tr><td>Metode</td><td>{{ $package->method->name ?? '-' }}</td></tr>
                    <tr><td>Kategori</td><td>{{ $package->category->name ?? '-' }}</td></tr>
                    <tr><td>Unit Kerja</td><td>{{ $package->organizationalUnit->name ?? '-' }}</td></tr>
                    <tr><td>PPK</td><td>{{ $package->ppk->name ?? '-' }}</td></tr>
                    <tr><td>PAGU</td><td class="text-end"><strong>{{ 'Rp ' . number_format($package->pagu_amount ?? 0, 0, ',', '.') }}</strong></td></tr>
                    <tr><td>Estimasi</td><td class="text-end">{{ 'Rp ' . number_format($package->estimated_amount ?? 0, 0, ',', '.') }}</td></tr>
                    <tr><td>Tahun</td><td>{{ $package->fiscal_year }}</td></tr>
                    @if($package->description)<tr><td>Deskripsi</td><td>{{ $package->description }}</td></tr>@endif
                </table>
            </div>
        </div>

        {{-- Item Table --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-list-ul me-2"></i>Item / Jasa</h6></div>
            <div class="card-body">
                <table class="table table-bordered table-sm">
                    <thead class="table-light">
                        <tr>
                            <th width="40">No</th>
                            <th>Uraian</th>
                            <th>Spesifikasi</th>
                            <th width="60" class="text-center">Vol</th>
                            <th width="60" class="text-center">Sat</th>
                            <th width="130" class="text-end">Harga Satuan</th>
                            <th width="130" class="text-end">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($package->items as $item)
                        <tr>
                            <td class="text-center">{{ $item->item_number }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->specification ?? '-' }}</td>
                            <td class="text-center">{{ $item->quantity }}</td>
                            <td class="text-center">{{ $item->unit }}</td>
                            <td class="text-end">{{ 'Rp ' . number_format($item->unit_price, 0, ',', '.') }}</td>
                            <td class="text-end">{{ 'Rp ' . number_format($item->total_price, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted">Belum ada item</td></tr>
                        @endforelse
                    </tbody>
                    @if($package->items->count() > 0)
                    <tfoot><tr><th colspan="6" class="text-end">Total:</th><th class="text-end">{{ 'Rp ' . number_format($package->items->sum('total_price'), 0, ',', '.') }}</th></tr></tfoot>
                    @endif
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        {{-- Status Card --}}
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-activity me-2"></i>Status</h6></div>
            <div class="card-body">
                <div class="text-center mb-3">
                    <span class="badge bg-{{ $package->status === 'COMPLETED' ? 'success' : ($package->status === 'ACTIVE' ? 'primary' : ($package->status === 'PENDING_APPROVAL' ? 'warning' : 'secondary')) }} fs-6">{{ $package->status }}</span>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between small mb-1">
                        <span>Progress</span><span>{{ $package->workflow_progress ?? 0 }}%</span>
                    </div>
                    <div class="progress" style="height: 20px;">
                        <div class="progress-bar bg-{{ ($package->workflow_progress ?? 0) == 100 ? 'success' : 'primary' }}" style="width: {{ $package->workflow_progress ?? 0 }}%"></div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kontrak --}}
        @if($package->contract)
        <div class="card shadow-sm mb-4">
            <div class="card-header"><h6 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Kontrak</h6></div>
            <div class="card-body">
                <table class="table table-sm">
                    <tr><td>Nomor</td><td><a href="{{ route('contracts.show', $package->contract) }}">{{ $package->contract->contract_number }}</a></td></tr>
                    <tr><td>Nilai</td><td class="text-end">{{ $package->contract->contract_value_formatted }}</td></tr>
                    <tr><td>Status</td><td><span class="badge bg-{{ $package->contract->status_color }}">{{ $package->contract->status }}</span></td></tr>
                </table>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

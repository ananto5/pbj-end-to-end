@extends('layouts.app')

@section('title', 'Unit Kerja')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item active">Unit Kerja</li>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-building me-2"></i>Master Data Unit Kerja</h4>
    <a href="{{ route('master.units.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i> Tambah Unit
    </a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th width="80">Kode</th>
                        <th>Nama Unit</th>
                        <th width="100">Level</th>
                        <th width="100">Telepon</th>
                        <th width="80">Status</th>
                        <th width="120">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($units as $unit)
                    <tr>
                        <td><span class="badge bg-secondary">{{ $unit->code }}</span></td>
                        <td>
                            @if($unit->parent)
                                <span class="text-muted">{{ $unit->parent->name }} / </span>
                            @endif
                            <strong>{{ $unit->name }}</strong>
                        </td>
                        <td><span class="badge bg-info">Level {{ $unit->level }}</span></td>
                        <td>{{ $unit->phone ?? '-' }}</td>
                        <td>
                            @if($unit->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-danger">Nonaktif</span>
                            @endif
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('master.units.edit', $unit) }}" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="{{ route('master.units.destroy', $unit) }}" method="POST" class="d-inline"
                                      onsubmit="return confirm('Hapus unit ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            Belum ada data unit kerja
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-center mt-3">
            {{ $units->links() }}
        </div>
    </div>
</div>
@endsection

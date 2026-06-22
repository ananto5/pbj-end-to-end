@extends('layouts.app')

@section('title', 'Buat Paket Pengadaan')

@section('breadcrumb')
    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
    <li class="breadcrumb-item"><a href="{{ route('packages.index') }}">Paket Pengadaan</a></li>
    <li class="breadcrumb-item active">Buat Baru</li>
@endsection

@section('content')
<form action="{{ route('packages.store') }}" method="POST" id="packageForm">
    @csrf

    {{-- Info Dasar --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0"><i class="bi bi-info-circle me-2"></i>Informasi Dasar</h6></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-8 mb-3">
                    <label for="name" class="form-label">Nama Paket <span class="text-danger">*</span></label>
                    <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Contoh: Pengadaan Laptop Kantor" required>
                    @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="fiscal_year" class="form-label">Tahun Anggaran <span class="text-danger">*</span></label>
                    <input type="number" name="fiscal_year" id="fiscal_year" class="form-control" value="{{ old('fiscal_year', date('Y')) }}" min="2020" max="2030" required>
                </div>
            </div>
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="procurement_category_id" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select name="procurement_category_id" id="procurement_category_id" class="form-select @error('procurement_category_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Kategori --</option>
                        @foreach($categories as $cat)
                            <option value="{{ $cat->id }}" {{ old('procurement_category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                    @error('procurement_category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="procurement_method_id" class="form-label">Metode Pengadaan <span class="text-danger">*</span></label>
                    <select name="procurement_method_id" id="procurement_method_id" class="form-select @error('procurement_method_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Metode --</option>
                        @foreach($methods as $method)
                            <option value="{{ $method->id }}" {{ old('procurement_method_id') == $method->id ? 'selected' : '' }}>{{ $method->name }} ({{ $method->short_name }})</option>
                        @endforeach
                    </select>
                    @error('procurement_method_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="organizational_unit_id" class="form-label">Unit Kerja <span class="text-danger">*</span></label>
                    <select name="organizational_unit_id" id="organizational_unit_id" class="form-select @error('organizational_unit_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Unit --</option>
                        @foreach($units as $unit)
                            <option value="{{ $unit->id }}" {{ old('organizational_unit_id') == $unit->id ? 'selected' : '' }}>{{ $unit->name }}</option>
                        @endforeach
                    </select>
                    @error('organizational_unit_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea name="description" id="description" rows="3" class="form-control" placeholder="Deskripsi singkat tentang paket pengadaan">{{ old('description') }}</textarea>
            </div>
        </div>
    </div>

    {{-- Anggaran & Pejabat --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header"><h6 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Anggaran & Pejabat</h6></div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-4 mb-3">
                    <label for="pagu_amount" class="form-label">Nilai PAGU <span class="text-danger">*</span></label>
                    <div class="input-group">
                        <span class="input-group-text">Rp</span>
                        <input type="text" name="pagu_amount_display" id="pagu_amount_display" class="form-control currency" value="{{ old('pagu_amount') ? number_format(old('pagu_amount'), 0, ',', '.') : '' }}" placeholder="0" required>
                        <input type="hidden" name="pagu_amount" id="pagu_amount" value="{{ old('pagu_amount') }}">
                    </div>
                </div>
                <div class="col-md-4 mb-3">
                    <label for="ppk_official_id" class="form-label">PPK <span class="text-danger">*</span></label>
                    <select name="ppk_official_id" id="ppk_official_id" class="form-select @error('ppk_official_id') is-invalid @enderror" required>
                        <option value="">-- Pilih PPK --</option>
                        @foreach($ppks as $ppk)
                            <option value="{{ $ppk->id }}" {{ old('ppk_official_id') == $ppk->id ? 'selected' : '' }}>{{ $ppk->name }} - {{ $ppk->jabatan }}</option>
                        @endforeach
                    </select>
                    @error('ppk_official_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4 mb-3">
                    <label for="pejabat_pengadaan_official_id" class="form-label">Pejabat Pengadaan</label>
                    <select name="pejabat_pengadaan_official_id" id="pejabat_pengadaan_official_id" class="form-select">
                        <option value="">-- Pilih --</option>
                        @foreach($pejabatPengadaans ?? [] as $pejabat)
                            <option value="{{ $pejabat->id }}" {{ old('pejabat_pengadaan_official_id') == $pejabat->id ? 'selected' : '' }}>{{ $pejabat->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <label for="planned_start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="planned_start_date" id="planned_start_date" class="form-control" value="{{ old('planned_start_date') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label for="planned_end_date" class="form-label">Tanggal Selesai</label>
                    <input type="date" name="planned_end_date" id="planned_end_date" class="form-control" value="{{ old('planned_end_date') }}">
                </div>
                <div class="col-md-3 mb-3">
                    <label class="form-label d-block">Termasuk Pajak</label>
                    <div class="form-check form-check-inline mt-2">
                        <input type="radio" name="is_tax_included" id="tax_excluded" value="0" class="form-check-input" {{ !old('is_tax_included') ? 'checked' : '' }}>
                        <label class="form-check-label" for="tax_excluded">Tidak</label>
                    </div>
                    <div class="form-check form-check-inline">
                        <input type="radio" name="is_tax_included" id="tax_included" value="1" class="form-check-input" {{ old('is_tax_included') ? 'checked' : '' }}>
                        <label class="form-check-label" for="tax_included">Ya</label>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Item/Jasa --}}
    <div class="card shadow-sm mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="mb-0"><i class="bi bi-list-ul me-2"></i>Item / Jasa</h6>
            <button type="button" class="btn btn-sm btn-success" onclick="addItem()"><i class="bi bi-plus-circle me-1"></i> Tambah Item</button>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="itemsTable">
                    <thead class="table-light">
                        <tr>
                            <th width="50">No</th>
                            <th>Uraian</th>
                            <th>Spesifikasi</th>
                            <th width="80">Vol</th>
                            <th width="80">Satuan</th>
                            <th width="150">Harga Satuan</th>
                            <th width="150">Total</th>
                            <th width="60">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="itemsBody"></tbody>
                    <tfoot>
                        <tr><th colspan="6" class="text-end">Total:</th><th id="totalAmount" class="text-end">Rp 0</th><th></th></tr>
                    </tfoot>
                </table>
            </div>
            <div id="noItemsMessage" class="text-center text-muted py-3">
                <i class="bi bi-inbox fs-2 d-block mb-2"></i>Belum ada item. Klik "Tambah Item" untuk menambahkan.
            </div>
        </div>
    </div>

    {{-- Submit --}}
    <div class="d-flex justify-content-end gap-2 mb-4">
        <a href="{{ route('packages.index') }}" class="btn btn-secondary"><i class="bi bi-arrow-left me-1"></i> Kembali</a>
        <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan sebagai Draft</button>
    </div>
</form>
@endsection

@push('scripts')
<script>
let itemCount = 0;
function addItem() {
    itemCount++;
    document.getElementById('noItemsMessage').classList.add('d-none');
    const row = document.createElement('tr');
    row.innerHTML = `
        <td class="text-center item-number">${itemCount}</td>
        <td><input type="text" name="items[${itemCount}][name]" class="form-control form-control-sm" placeholder="Nama item" required></td>
        <td><input type="text" name="items[${itemCount}][specification]" class="form-control form-control-sm" placeholder="Spesifikasi"></td>
        <td><input type="number" name="items[${itemCount}][quantity]" class="form-control form-control-sm item-qty" value="1" min="0.01" step="0.01" required></td>
        <td><input type="text" name="items[${itemCount}][unit]" class="form-control form-control-sm" value="unit" required></td>
        <td><input type="text" name="items[${itemCount}][unit_price_display]" class="form-control form-control-sm item-price currency" placeholder="0" required>
            <input type="hidden" name="items[${itemCount}][unit_price]" class="item-price-hidden"></td>
        <td class="text-end item-total">Rp 0</td>
        <td class="text-center"><button type="button" class="btn btn-sm btn-outline-danger" onclick="removeItem(this)"><i class="bi bi-trash"></i></button></td>
    `;
    document.getElementById('itemsBody').appendChild(row);
    row.querySelector('.item-qty').addEventListener('input', () => calculateRow(row));
    row.querySelector('.item-price').addEventListener('input', function() {
        const v = this.value.replace(/\./g, '');
        this.parentElement.querySelector('.item-price-hidden').value = v;
        calculateRow(row);
    });
}
function removeItem(btn) {
    btn.closest('tr').remove();
    if (!document.querySelectorAll('#itemsBody tr').length) document.getElementById('noItemsMessage').classList.remove('d-none');
    calculateTotal();
}
function calculateRow(row) {
    const qty = parseFloat(row.querySelector('.item-qty').value) || 0;
    const price = parseFloat(row.querySelector('.item-price-hidden').value) || 0;
    row.querySelector('.item-total').textContent = 'Rp ' + (qty * price).toLocaleString('id-ID');
    calculateTotal();
}
function calculateTotal() {
    let total = 0;
    document.querySelectorAll('#itemsBody tr').forEach(r => {
        const q = parseFloat(r.querySelector('.item-qty').value) || 0;
        const p = parseFloat(r.querySelector('.item-price-hidden').value) || 0;
        total += q * p;
    });
    document.getElementById('totalAmount').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('estimated_amount').value = total;
}
document.querySelectorAll('.currency').forEach(input => {
    input.addEventListener('input', function() {
        const v = this.value.replace(/\./g, '');
        this.value = parseInt(v).toLocaleString('id-ID');
        const h = this.parentElement.querySelector('input[type="hidden"]');
        if (h) h.value = v;
    });
});
</script>
@endpush

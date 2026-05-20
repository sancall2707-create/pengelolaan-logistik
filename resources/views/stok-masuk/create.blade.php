@extends('layouts.app')
@section('title', 'Input Stok Masuk')
@section('breadcrumb', 'Transaksi / Stok Masuk / Input')

@push('styles')
<style>
.detail-row { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:0.75rem; align-items:end; margin-bottom:0.75rem; padding:1rem; background:#f8fafc; border-radius:10px; border:1px solid #e2e8f0; }
.btn-remove-row { background:none; border:none; color:#dc2626; cursor:pointer; padding:0.4rem; border-radius:6px; font-size:0.9rem; }
.btn-remove-row:hover { background:#fef2f2; }
</style>
@endpush

@section('content')
<div style="max-width:860px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-arrow-down-to-bracket"></i> Input Stok Masuk</h5>
        <a href="{{ route('stok-masuk.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i><ul style="margin:0; padding-left:1rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('stok-masuk.store') }}">
            @csrf
            <div style="background:#eff6ff; border:1px solid #bfdbfe; border-radius:10px; padding:1rem 1.25rem; margin-bottom:1.5rem;">
                <div style="font-size:0.8rem; color:#64748b; margin-bottom:0.25rem;">ID Stok Masuk (Auto)</div>
                <div style="font-weight:700; color:#1d4ed8; font-family:monospace; font-size:1.05rem;">{{ $nextId }}</div>
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div class="form-group">
                    <label class="form-label">Tanggal Masuk <span class="req">*</span></label>
                    <input type="date" name="TglMasuk" class="form-control" value="{{ old('TglMasuk', today()->format('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">No. Karyawan Penerima <span class="req">*</span></label>
                    <select name="NoKaryawan" class="form-control form-select" required>
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($karyawans as $k)
                        <option value="{{ $k->NoKaryawan }}" {{ old('NoKaryawan') == $k->NoKaryawan ? 'selected' : '' }}>
                            {{ $k->NamaKaryawan }} ({{ $k->NoKaryawan }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="Keterangan" class="form-control" value="{{ old('Keterangan') }}" placeholder="Keterangan tambahan (opsional)">
                </div>
            </div>

            <!-- Detail Barang -->
            <div style="border:1.5px solid #e2e8f0; border-radius:12px; padding:1.25rem; margin-bottom:1.25rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <h6 style="font-weight:700; color:#1e293b;"><i class="fas fa-list" style="color:#2563a8;"></i> Detail Barang Masuk</h6>
                    <button type="button" onclick="addRow()" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah Barang</button>
                </div>
                <div style="display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:0.75rem; padding:0 0 0.5rem; font-size:0.78rem; font-weight:600; color:#64748b;">
                    <div>Material</div><div>Jumlah</div><div>Harga Satuan (Rp)</div><div></div>
                </div>
                <div id="detailContainer"></div>
            </div>

            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Stok Masuk</button>
                <a href="{{ route('stok-masuk.index') }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>

@push('scripts')
@php $barangsJs = $barangs->map(fn($b) => ['id' => $b->IdBarang, 'nama' => $b->NamaBarang, 'satuan' => $b->Satuan, 'harga' => $b->HargaSatuan])->values(); @endphp
<script>
const barangs = @json($barangsJs);
let rowCount = 0;

function addRow(idBarang='', jumlah='', harga='') {
    const idx = rowCount++;
    const options = barangs.map(b =>
        `<option value="${b.id}" data-harga="${b.harga}" ${b.id===idBarang?'selected':''}>${b.id} – ${b.nama} (${b.satuan})</option>`
    ).join('');
    const html = `<div class="detail-row" id="row-${idx}">
        <div class="form-group" style="margin:0;">
            <select name="details[${idx}][IdBarang]" class="form-control form-select" required onchange="fillHarga(this,${idx})">
                <option value="">-- Pilih Barang --</option>${options}
            </select>
        </div>
        <div class="form-group" style="margin:0;">
            <input type="number" name="details[${idx}][Jumlah]" class="form-control" value="${jumlah}" min="1" required placeholder="Qty">
        </div>
        <div class="form-group" style="margin:0;">
            <input type="number" name="details[${idx}][HargaSatuan]" id="harga-${idx}" class="form-control" value="${harga}" min="0" step="500" required placeholder="Harga">
        </div>
        <button type="button" class="btn-remove-row" onclick="removeRow(${idx})" title="Hapus baris"><i class="fas fa-trash"></i></button>
    </div>`;
    document.getElementById('detailContainer').insertAdjacentHTML('beforeend', html);
}

function fillHarga(sel, idx) {
    const opt = sel.options[sel.selectedIndex];
    const harga = opt.dataset.harga || 0;
    document.getElementById(`harga-${idx}`).value = harga;
}

function removeRow(idx) {
    const el = document.getElementById(`row-${idx}`);
    if (el && document.querySelectorAll('.detail-row').length > 1) el.remove();
}

// Init with 1 row
addRow();
</script>
@endpush
@endsection

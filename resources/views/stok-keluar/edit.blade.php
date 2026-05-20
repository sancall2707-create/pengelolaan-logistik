@extends('layouts.app')
@section('title', 'Edit Stok Keluar')
@section('breadcrumb', 'Transaksi / Stok Keluar / Edit')

@push('styles')
<style>
.detail-row { display:grid; grid-template-columns:2fr 1fr 1fr auto; gap:0.75rem; align-items:end; margin-bottom:0.75rem; padding:1rem; background:#f8fafc; border-radius:10px; border:1px solid #e2e8f0; }
.btn-remove-row { background:none; border:none; color:#dc2626; cursor:pointer; padding:0.4rem; border-radius:6px; }
</style>
@endpush

@section('content')
<div style="max-width:860px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-pen-to-square"></i> Edit Stok Keluar – {{ $stokKeluar->NoFaktur }}</h5>
        <a href="{{ route('stok-keluar.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        @if($errors->any())
        <div class="alert alert-danger"><i class="fas fa-circle-exclamation"></i><ul style="margin:0; padding-left:1rem;">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('stok-keluar.update', $stokKeluar->NoFaktur) }}" enctype="multipart/form-data">
            @csrf @method('PUT')
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem; margin-bottom:1rem;">
                <div class="form-group">
                    <label class="form-label">Tanggal Keluar <span class="req">*</span></label>
                    <input type="date" name="TglKeluar" class="form-control" value="{{ old('TglKeluar', $stokKeluar->TglKeluar->format('Y-m-d')) }}" required>
                </div>
                <div class="form-group">
                    <label class="form-label">Karyawan Penerima <span class="req">*</span></label>
                    <select name="NoKaryawan" class="form-control form-select" required>
                        @foreach($karyawans as $k)
                        <option value="{{ $k->NoKaryawan }}" {{ old('NoKaryawan', $stokKeluar->NoKaryawan) == $k->NoKaryawan ? 'selected' : '' }}>
                            {{ $k->NamaKaryawan }} ({{ $k->NoKaryawan }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Upload Memo Baru (opsional)</label>
                    <input type="file" name="FileMemo" class="form-control" accept=".pdf,.jpg,.jpeg,.png">
                    @if($stokKeluar->FileMemo)
                    <div style="font-size:0.75rem; color:#64748b; margin-top:4px;">
                        Memo saat ini: <a href="{{ Storage::url($stokKeluar->FileMemo) }}" target="_blank">Lihat File</a>
                    </div>
                    @endif
                </div>
                <div class="form-group">
                    <label class="form-label">Keterangan</label>
                    <input type="text" name="Keterangan" class="form-control" value="{{ old('Keterangan', $stokKeluar->Keterangan) }}">
                </div>
            </div>
            <div style="border:1.5px solid #e2e8f0; border-radius:12px; padding:1.25rem; margin-bottom:1.25rem;">
                <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:1rem;">
                    <h6 style="font-weight:700;"><i class="fas fa-list" style="color:#ea580c;"></i> Detail Barang</h6>
                    <button type="button" onclick="addRow()" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah</button>
                </div>
                <div id="detailContainer"></div>
            </div>
            <div style="display:flex; gap:0.75rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('stok-keluar.index') }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>

@push('scripts')
@php
$barangsJs = $barangs->map(fn($b) => ['id' => $b->IdBarang, 'nama' => $b->NamaBarang, 'satuan' => $b->Satuan, 'harga' => $b->HargaSatuan, 'stok' => $b->JumlahStok])->values();
$existingJs = $stokKeluar->details->map(fn($d) => ['IdBarang' => $d->IdBarang, 'Jumlah' => $d->Jumlah, 'HargaSatuan' => $d->HargaSatuan])->values();
@endphp
<script>
const barangs = @json($barangsJs);
const existingDetails = @json($existingJs);
let rowCount = 0;

function addRow(idBarang='', jumlah='', harga='') {
    const idx = rowCount++;
    const options = barangs.map(b =>
        `<option value="${b.id}" data-harga="${b.harga}" ${b.id===idBarang?'selected':''}>${b.id} – ${b.nama} (${b.satuan})</option>`
    ).join('');
    const html = `<div class="detail-row" id="row-${idx}">
        <div class="form-group" style="margin:0;"><select name="details[${idx}][IdBarang]" class="form-control form-select" required onchange="fillHarga(this,${idx})"><option value="">-- Pilih --</option>${options}</select></div>
        <div class="form-group" style="margin:0;"><input type="number" name="details[${idx}][Jumlah]" class="form-control" value="${jumlah}" min="1" required></div>
        <div class="form-group" style="margin:0;"><input type="number" name="details[${idx}][HargaSatuan]" id="harga-${idx}" class="form-control" value="${harga}" min="0" step="500" required></div>
        <button type="button" class="btn-remove-row" onclick="removeRow(${idx})"><i class="fas fa-trash"></i></button>
    </div>`;
    document.getElementById('detailContainer').insertAdjacentHTML('beforeend', html);
}
function fillHarga(sel, idx) { document.getElementById(`harga-${idx}`).value = sel.options[sel.selectedIndex].dataset.harga || 0; }
function removeRow(idx) { const el = document.getElementById(`row-${idx}`); if (el && document.querySelectorAll('.detail-row').length > 1) el.remove(); }
existingDetails.forEach(d => addRow(d.IdBarang, d.Jumlah, d.HargaSatuan));
</script>
@endpush
@endsection

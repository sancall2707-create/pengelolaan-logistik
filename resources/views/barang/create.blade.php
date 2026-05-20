@extends('layouts.app')
@section('title', 'Tambah Barang')
@section('breadcrumb', 'Master Data / Barang / Tambah')

@section('content')
<div style="max-width:640px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-plus-circle"></i> Tambah Barang Baru</h5>
        <a href="{{ route('barang.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('barang.store') }}">
            @csrf
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group" style="grid-column:span 1;">
                    <label class="form-label">ID / Kode Barang <span class="req">*</span></label>
                    <input type="text" name="IdBarang" class="form-control {{ $errors->has('IdBarang') ? 'is-invalid' : '' }}"
                        value="{{ old('IdBarang') }}" placeholder="Contoh: SMN-001" maxlength="15">
                    @error('IdBarang')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan <span class="req">*</span></label>
                    <input type="text" name="Satuan" class="form-control {{ $errors->has('Satuan') ? 'is-invalid' : '' }}"
                        value="{{ old('Satuan') }}" placeholder="Sak / Batang / M³ / Lembar" maxlength="30">
                    @error('Satuan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Nama Barang <span class="req">*</span></label>
                    <input type="text" name="NamaBarang" class="form-control {{ $errors->has('NamaBarang') ? 'is-invalid' : '' }}"
                        value="{{ old('NamaBarang') }}" placeholder="Nama lengkap material" maxlength="150">
                    @error('NamaBarang')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="Kategori" class="form-control" list="kategoriList"
                        value="{{ old('Kategori') }}" placeholder="Pilih atau ketik kategori baru">
                    <datalist id="kategoriList">
                        @foreach($kategoris as $k)<option value="{{ $k }}">@endforeach
                        <option value="Semen & Bahan Perekat">
                        <option value="Besi Beton Polos">
                        <option value="Besi Beton Ulir / Deformed Bar">
                        <option value="Material Dinding, Fasad & Finishing">
                    </datalist>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Stok Awal <span class="req">*</span></label>
                    <input type="number" name="JumlahStok" class="form-control {{ $errors->has('JumlahStok') ? 'is-invalid' : '' }}"
                        value="{{ old('JumlahStok', 0) }}" min="0">
                    @error('JumlahStok')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Stok Minimum <span class="req">*</span></label>
                    <input type="number" name="StokMinimum" class="form-control {{ $errors->has('StokMinimum') ? 'is-invalid' : '' }}"
                        value="{{ old('StokMinimum', 10) }}" min="0">
                    @error('StokMinimum')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Harga Satuan (Rp) <span class="req">*</span></label>
                    <input type="number" name="HargaSatuan" class="form-control {{ $errors->has('HargaSatuan') ? 'is-invalid' : '' }}"
                        value="{{ old('HargaSatuan', 0) }}" min="0" step="500">
                    @error('HargaSatuan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('barang.index') }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

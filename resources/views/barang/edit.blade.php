@extends('layouts.app')
@section('title', 'Edit Barang')
@section('breadcrumb', 'Master Data / Barang / Edit')

@section('content')
<div style="max-width:640px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-pen-to-square"></i> Edit Data Barang</h5>
        <a href="{{ route('barang.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('barang.update', $barang->IdBarang) }}">
            @csrf @method('PUT')
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1rem;">
                <div class="form-group">
                    <label class="form-label">ID / Kode Barang</label>
                    <input type="text" class="form-control" value="{{ $barang->IdBarang }}" disabled style="background:#f8fafc; color:#64748b;">
                </div>
                <div class="form-group">
                    <label class="form-label">Satuan <span class="req">*</span></label>
                    <input type="text" name="Satuan" class="form-control {{ $errors->has('Satuan') ? 'is-invalid' : '' }}"
                        value="{{ old('Satuan', $barang->Satuan) }}" maxlength="30">
                    @error('Satuan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Nama Barang <span class="req">*</span></label>
                    <input type="text" name="NamaBarang" class="form-control {{ $errors->has('NamaBarang') ? 'is-invalid' : '' }}"
                        value="{{ old('NamaBarang', $barang->NamaBarang) }}" maxlength="150">
                    @error('NamaBarang')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Kategori</label>
                    <input type="text" name="Kategori" class="form-control" list="kategoriList"
                        value="{{ old('Kategori', $barang->Kategori) }}">
                    <datalist id="kategoriList">
                        @foreach($kategoris as $k)<option value="{{ $k }}">@endforeach
                    </datalist>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah Stok <span class="req">*</span></label>
                    <input type="number" name="JumlahStok" class="form-control {{ $errors->has('JumlahStok') ? 'is-invalid' : '' }}"
                        value="{{ old('JumlahStok', $barang->JumlahStok) }}" min="0">
                    @error('JumlahStok')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label class="form-label">Stok Minimum <span class="req">*</span></label>
                    <input type="number" name="StokMinimum" class="form-control {{ $errors->has('StokMinimum') ? 'is-invalid' : '' }}"
                        value="{{ old('StokMinimum', $barang->stokMinimum?->StokMinimum ?? 10) }}" min="0">
                    @error('StokMinimum')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
                <div class="form-group" style="grid-column:span 2;">
                    <label class="form-label">Harga Satuan (Rp) <span class="req">*</span></label>
                    <input type="number" name="HargaSatuan" class="form-control {{ $errors->has('HargaSatuan') ? 'is-invalid' : '' }}"
                        value="{{ old('HargaSatuan', $barang->HargaSatuan) }}" min="0" step="500">
                    @error('HargaSatuan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:0.5rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('barang.index') }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

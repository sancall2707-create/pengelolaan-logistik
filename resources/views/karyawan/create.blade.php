@extends('layouts.app')
@section('title', 'Tambah Karyawan')
@section('breadcrumb', 'Master Data / Karyawan / Tambah')

@section('content')
<div style="max-width:540px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-user-plus"></i> Tambah Karyawan Baru</h5>
        <a href="{{ route('karyawan.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('karyawan.store') }}">
            @csrf
            <div class="form-group">
                <label class="form-label">No. Karyawan <span class="req">*</span></label>
                <input type="text" name="NoKaryawan" class="form-control {{ $errors->has('NoKaryawan') ? 'is-invalid' : '' }}"
                    value="{{ old('NoKaryawan') }}" placeholder="Contoh: KRY-001" maxlength="15">
                @error('NoKaryawan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Nama Karyawan <span class="req">*</span></label>
                <input type="text" name="NamaKaryawan" class="form-control {{ $errors->has('NamaKaryawan') ? 'is-invalid' : '' }}"
                    value="{{ old('NamaKaryawan') }}" placeholder="Nama lengkap karyawan" maxlength="100">
                @error('NamaKaryawan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jabatan <span class="req">*</span></label>
                <input type="text" name="Jabatan" class="form-control {{ $errors->has('Jabatan') ? 'is-invalid' : '' }}"
                    value="{{ old('Jabatan') }}" placeholder="Jabatan karyawan" maxlength="100">
                @error('Jabatan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

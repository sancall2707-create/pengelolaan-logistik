@extends('layouts.app')
@section('title', 'Edit Karyawan')
@section('breadcrumb', 'Master Data / Karyawan / Edit')

@section('content')
<div style="max-width:540px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-user-pen"></i> Edit Data Karyawan</h5>
        <a href="{{ route('karyawan.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('karyawan.update', $karyawan->NoKaryawan) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">No. Karyawan</label>
                <input type="text" class="form-control" value="{{ $karyawan->NoKaryawan }}" disabled style="background:#f8fafc; color:#64748b;">
            </div>
            <div class="form-group">
                <label class="form-label">Nama Karyawan <span class="req">*</span></label>
                <input type="text" name="NamaKaryawan" class="form-control {{ $errors->has('NamaKaryawan') ? 'is-invalid' : '' }}"
                    value="{{ old('NamaKaryawan', $karyawan->NamaKaryawan) }}" maxlength="100">
                @error('NamaKaryawan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label class="form-label">Jabatan <span class="req">*</span></label>
                <input type="text" name="Jabatan" class="form-control {{ $errors->has('Jabatan') ? 'is-invalid' : '' }}"
                    value="{{ old('Jabatan', $karyawan->Jabatan) }}" maxlength="100">
                @error('Jabatan')<div class="invalid-feedback"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:1.5rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Perbarui</button>
                <a href="{{ route('karyawan.index') }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

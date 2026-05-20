@extends('layouts.app')
@section('title', 'Edit Invoice Draft')
@section('breadcrumb', 'Invoice / Edit Draft')

@section('content')
<div style="max-width:600px;">
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-pen-to-square"></i> Edit Invoice Draft – {{ $invoice->NoInvoice }}</h5>
        <a href="{{ route('invoice.show', $invoice->NoInvoice) }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="card-body">
        <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:1rem; margin-bottom:1.5rem; font-size:0.875rem; color:#92400e;">
            <i class="fas fa-info-circle"></i> Hanya invoice berstatus <strong>Draft</strong> yang dapat diedit.
        </div>
        <form method="POST" action="{{ route('invoice.update', $invoice->NoInvoice) }}">
            @csrf @method('PUT')
            <div class="form-group">
                <label class="form-label">Catatan (Internal)</label>
                <textarea name="CatatanManager" class="form-control" rows="4" placeholder="Tambahkan catatan internal untuk invoice ini...">{{ old('CatatanManager', $invoice->CatatanManager) }}</textarea>
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
                <a href="{{ route('invoice.show', $invoice->NoInvoice) }}" class="btn btn-outline"><i class="fas fa-xmark"></i> Batal</a>
            </div>
        </form>
    </div>
</div>
</div>
@endsection

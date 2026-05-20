@extends('layouts.app')
@section('title', 'Laporan')
@section('breadcrumb', 'Invoice & Laporan / Laporan')

@section('content')
<div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:1.25rem;">
    <div class="card" style="transition:box-shadow 0.2s;">
        <div class="card-body" style="text-align:center; padding:2.5rem 1.5rem;">
            <div style="width:64px; height:64px; background:#eff6ff; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:1.5rem; color:#2563a8;">
                <i class="fas fa-arrow-down-to-bracket"></i>
            </div>
            <h4 style="font-weight:700; margin-bottom:0.5rem;">Laporan Stok Masuk</h4>
            <p style="color:#64748b; font-size:0.875rem; margin-bottom:1.5rem;">Laporan seluruh transaksi penerimaan material berdasarkan rentang tanggal.</p>
            <a href="{{ route('laporan.stok-masuk') }}" class="btn btn-primary" style="width:100%; justify-content:center;">
                <i class="fas fa-eye"></i> Lihat Laporan
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align:center; padding:2.5rem 1.5rem;">
            <div style="width:64px; height:64px; background:#fff7ed; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:1.5rem; color:#ea580c;">
                <i class="fas fa-arrow-up-from-bracket"></i>
            </div>
            <h4 style="font-weight:700; margin-bottom:0.5rem;">Laporan Stok Keluar</h4>
            <p style="color:#64748b; font-size:0.875rem; margin-bottom:1.5rem;">Laporan seluruh transaksi pengeluaran material berdasarkan rentang tanggal.</p>
            <a href="{{ route('laporan.stok-keluar') }}" class="btn btn-warning" style="width:100%; justify-content:center;">
                <i class="fas fa-eye"></i> Lihat Laporan
            </a>
        </div>
    </div>
    <div class="card">
        <div class="card-body" style="text-align:center; padding:2.5rem 1.5rem;">
            <div style="width:64px; height:64px; background:#f0fdf4; border-radius:16px; display:flex; align-items:center; justify-content:center; margin:0 auto 1.25rem; font-size:1.5rem; color:#16a34a;">
                <i class="fas fa-file-chart-column"></i>
            </div>
            <h4 style="font-weight:700; margin-bottom:0.5rem;">Rekap Bulanan</h4>
            <p style="color:#64748b; font-size:0.875rem; margin-bottom:1.5rem;">Laporan komprehensif stok masuk, keluar, dan saldo akhir per bulan.</p>
            <a href="{{ route('laporan.rekap') }}" class="btn btn-success" style="width:100%; justify-content:center;">
                <i class="fas fa-eye"></i> Lihat Laporan
            </a>
        </div>
    </div>
</div>
@endsection

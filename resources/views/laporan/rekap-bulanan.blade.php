@extends('layouts.app')
@section('title', 'Rekap Bulanan')
@section('breadcrumb', 'Laporan / Rekap Bulanan')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-file-chart-column"></i> Rekap Stok Bulanan</h5>
        <a href="{{ route('laporan.rekap-pdf', ['bulan' => $bulan]) }}" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> Download PDF</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
            <form method="GET" style="display:flex; gap:0.75rem; align-items:center;">
                <label style="font-size:0.875rem; font-weight:600; color:#475569;">Bulan:</label>
                <input type="month" name="bulan" value="{{ $bulan }}" class="form-control" style="width:200px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Tampilkan</button>
            </form>
        </div>
        <div style="padding:1rem 1.5rem; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:0.85rem; color:#475569;">
            Periode: <strong>{{ $dari->format('d M Y') }}</strong> s/d <strong>{{ $sampai->format('d M Y') }}</strong>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Nama Material</th>
                        <th>Satuan</th>
                        <th style="text-align:right;">Stok Awal</th>
                        <th style="text-align:right; color:#16a34a;">Masuk</th>
                        <th style="text-align:right; color:#dc2626;">Keluar</th>
                        <th style="text-align:right;">Stok Akhir</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($barangs as $b)
                    <tr>
                        <td style="font-family:monospace; font-size:0.82rem;">{{ $b['IdBarang'] }}</td>
                        <td style="font-weight:600;">{{ $b['NamaBarang'] }}</td>
                        <td>{{ $b['Satuan'] }}</td>
                        <td style="text-align:right;">{{ number_format($b['StokAwal']) }}</td>
                        <td style="text-align:right; color:#16a34a; font-weight:600;">+{{ number_format($b['Masuk']) }}</td>
                        <td style="text-align:right; color:#dc2626; font-weight:600;">-{{ number_format($b['Keluar']) }}</td>
                        <td style="text-align:right; font-weight:700;">{{ number_format($b['StokAkhir']) }}</td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="background:#f8fafc; font-weight:700;">
                        <td colspan="3" style="text-align:right; padding:0.85rem 1rem;">TOTAL</td>
                        <td style="text-align:right;">{{ number_format(collect($barangs)->sum('StokAwal')) }}</td>
                        <td style="text-align:right; color:#16a34a;">+{{ number_format(collect($barangs)->sum('Masuk')) }}</td>
                        <td style="text-align:right; color:#dc2626;">-{{ number_format(collect($barangs)->sum('Keluar')) }}</td>
                        <td style="text-align:right;">{{ number_format(collect($barangs)->sum('StokAkhir')) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
</div>
@endsection

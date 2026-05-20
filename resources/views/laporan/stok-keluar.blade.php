@extends('layouts.app')
@section('title', 'Laporan Stok Keluar')
@section('breadcrumb', 'Laporan / Stok Keluar')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-arrow-up-from-bracket"></i> Laporan Stok Keluar</h5>
        <a href="{{ route('laporan.stok-keluar-pdf', ['dari' => $dari, 'sampai' => $sampai]) }}" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> Download PDF</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
            <form method="GET" style="display:flex; gap:0.75rem; align-items:center; flex-wrap:wrap;">
                <label style="font-size:0.875rem; font-weight:600; color:#475569;">Dari:</label>
                <input type="date" name="dari" value="{{ $dari }}" class="form-control" style="width:170px;">
                <label style="font-size:0.875rem; font-weight:600; color:#475569;">Sampai:</label>
                <input type="date" name="sampai" value="{{ $sampai }}" class="form-control" style="width:170px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Tampilkan</button>
            </form>
        </div>
        <div style="padding:1rem 1.5rem; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-size:0.85rem; color:#475569;">
            Periode: <strong>{{ \Carbon\Carbon::parse($dari)->format('d M Y') }}</strong> s/d <strong>{{ \Carbon\Carbon::parse($sampai)->format('d M Y') }}</strong>
            &nbsp;|&nbsp; Total transaksi: <strong>{{ $data->count() }}</strong>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Material (Detail)</th>
                        <th>Total Qty</th>
                        <th>Total Nilai</th>
                        <th>Invoice</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($data as $s)
                    @php $totalNilai = $s->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan); @endphp
                    <tr>
                        <td><span class="badge badge-warning" style="font-family:monospace;">{{ $s->NoFaktur }}</span></td>
                        <td>{{ $s->TglKeluar->format('d M Y') }}</td>
                        <td>{{ $s->karyawan?->NamaKaryawan ?? '-' }}</td>
                        <td>@foreach($s->details as $d)<div style="font-size:0.8rem;">{{ $d->barang?->NamaBarang }} – <strong>{{ $d->Jumlah }} {{ $d->barang?->Satuan }}</strong></div>@endforeach</td>
                        <td style="font-weight:700;">{{ number_format($s->details->sum('Jumlah')) }}</td>
                        <td>Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td>
                            @if($s->invoice)
                            <span class="badge {{ $s->invoice->StatusInvoice === 'Disetujui' ? 'badge-success' : ($s->invoice->StatusInvoice === 'Diterbitkan' ? 'badge-info' : 'badge-secondary') }}">
                                {{ $s->invoice->StatusInvoice }}
                            </span>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="7" style="text-align:center; padding:3rem; color:#94a3b8;">Tidak ada data pada periode ini</td></tr>
                    @endforelse
                </tbody>
                @if($data->count() > 0)
                <tfoot>
                    <tr style="background:#f8fafc; font-weight:700;">
                        <td colspan="4" style="text-align:right; padding:0.85rem 1rem;">TOTAL</td>
                        <td>{{ number_format($data->sum(fn($s) => $s->details->sum('Jumlah'))) }}</td>
                        <td>Rp {{ number_format($data->sum(fn($s) => $s->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan)), 0, ',', '.') }}</td>
                        <td></td>
                    </tr>
                </tfoot>
                @endif
            </table>
        </div>
    </div>
</div>
@endsection

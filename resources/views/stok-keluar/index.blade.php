@extends('layouts.app')
@section('title', 'Stok Keluar')
@section('breadcrumb', 'Transaksi / Stok Keluar')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-arrow-up-from-bracket"></i> Riwayat Stok Keluar</h5>
        <a href="{{ route('stok-keluar.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Input Stok Keluar</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
            <form method="GET" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                <div style="position:relative; flex:1; min-width:180px; max-width:280px;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.85rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari No. Faktur / Karyawan..."
                        style="width:100%; padding:0.55rem 0.9rem 0.55rem 2.2rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem;">
                </div>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" style="width:160px;">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" style="width:160px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->anyFilled(['search','dari','sampai']))
                <a href="{{ route('stok-keluar.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </form>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Karyawan Penerima</th>
                        <th>Total Qty</th>
                        <th>Total Nilai</th>
                        <th>Memo</th>
                        <th>Invoice</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokKeluars as $s)
                    @php
                        $totalQty = $s->details->sum('Jumlah');
                        $totalNilai = $s->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan);
                        $invoiceStatus = $s->invoice?->StatusInvoice ?? '-';
                        $invBadge = match($invoiceStatus) {
                            'Draft' => 'badge-secondary',
                            'Diterbitkan' => 'badge-info',
                            'Disetujui' => 'badge-success',
                            'Ditolak' => 'badge-danger',
                            default => 'badge-secondary'
                        };
                    @endphp
                    <tr>
                        <td><span class="badge badge-warning" style="font-family:monospace;">{{ $s->NoFaktur }}</span></td>
                        <td>{{ $s->TglKeluar->format('d M Y') }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $s->karyawan?->NamaKaryawan ?? '-' }}</div>
                            <div style="font-size:0.75rem; color:#64748b;">{{ $s->karyawan?->Jabatan }}</div>
                        </td>
                        <td style="font-weight:600;">{{ number_format($totalQty) }}</td>
                        <td>Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td>
                            @if($s->FileMemo)
                            <a href="{{ Storage::url($s->FileMemo) }}" target="_blank" class="btn btn-outline btn-sm"><i class="fas fa-file"></i> Lihat</a>
                            @else
                            <span style="color:#94a3b8; font-size:0.8rem;">–</span>
                            @endif
                        </td>
                        <td>
                            @if($s->invoice)
                            <a href="{{ route('invoice.show', $s->invoice->NoInvoice) }}">
                                <span class="badge {{ $invBadge }}">{{ $invoiceStatus }}</span>
                            </a>
                            @else
                            <span class="badge badge-secondary">–</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                @if(!in_array($invoiceStatus, ['Diterbitkan', 'Disetujui']))
                                <a href="{{ route('stok-keluar.edit', $s->NoFaktur) }}" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('stok-keluar.destroy', $s->NoFaktur) }}"
                                    onsubmit="return confirm('Hapus stok keluar ini? Stok akan dikembalikan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                                @else
                                <span style="font-size:0.75rem; color:#94a3b8;">Terkunci</span>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center; padding:3rem; color:#94a3b8;"><i class="fas fa-arrow-up-from-bracket" style="font-size:2rem; display:block; margin-bottom:0.75rem;"></i>Belum ada data stok keluar</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stokKeluars->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.82rem; color:#64748b;">Menampilkan {{ $stokKeluars->firstItem() }}–{{ $stokKeluars->lastItem() }} dari {{ $stokKeluars->total() }} transaksi</span>
            <div class="pagination">{{ $stokKeluars->links() }}</div>
        </div>
        @endif
    </div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Stok Masuk')
@section('breadcrumb', 'Transaksi / Stok Masuk')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-arrow-down-to-bracket"></i> Riwayat Stok Masuk</h5>
        <a href="{{ route('stok-masuk.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Input Stok Masuk</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
            <form method="GET" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                <div style="position:relative; flex:1; min-width:180px; max-width:280px;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.85rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari ID/Nama Karyawan..."
                        style="width:100%; padding:0.55rem 0.9rem 0.55rem 2.2rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem;">
                </div>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" style="width:160px;">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" style="width:160px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->anyFilled(['search','dari','sampai']))
                <a href="{{ route('stok-masuk.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </form>
        </div>
        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>ID Stok Masuk</th>
                        <th>Tanggal</th>
                        <th>Karyawan</th>
                        <th>Jumlah Item</th>
                        <th>Total Qty</th>
                        <th>Total Nilai</th>
                        <th>Dicatat Oleh</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($stokMasuks as $s)
                    @php
                        $totalQty = $s->details->sum('Jumlah');
                        $totalNilai = $s->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan);
                    @endphp
                    <tr>
                        <td><span class="badge badge-info" style="font-family:monospace;">{{ $s->IdStokMasuk }}</span></td>
                        <td>{{ $s->TglMasuk->format('d M Y') }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $s->karyawan?->NamaKaryawan ?? '-' }}</div>
                            <div style="font-size:0.75rem; color:#64748b;">{{ $s->karyawan?->Jabatan }}</div>
                        </td>
                        <td><span class="badge badge-secondary">{{ $s->details->count() }} jenis</span></td>
                        <td style="font-weight:600;">{{ number_format($totalQty) }}</td>
                        <td>Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td style="font-size:0.8rem; color:#64748b;">{{ $s->pengguna?->NamaPengguna }}</td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('stok-masuk.edit', $s->IdStokMasuk) }}" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('stok-masuk.destroy', $s->IdStokMasuk) }}"
                                    onsubmit="return confirm('Hapus data stok masuk ini? Stok barang akan dikembalikan.')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center; padding:3rem; color:#94a3b8;"><i class="fas fa-arrow-down-to-bracket" style="font-size:2rem; display:block; margin-bottom:0.75rem;"></i>Belum ada data stok masuk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($stokMasuks->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.82rem; color:#64748b;">Menampilkan {{ $stokMasuks->firstItem() }}–{{ $stokMasuks->lastItem() }} dari {{ $stokMasuks->total() }} transaksi</span>
            <div class="pagination">{{ $stokMasuks->links() }}</div>
        </div>
        @endif
    </div>
</div>
@endsection

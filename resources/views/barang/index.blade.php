@extends('layouts.app')
@section('title', 'Data Barang')
@section('breadcrumb', 'Master Data / Barang')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-boxes-stacking"></i> Daftar Material Logistik</h5>
        <a href="{{ route('barang.create') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Barang</a>
    </div>
    <div class="card-body" style="padding:0;">
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0; display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
            <form method="GET" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center; flex:1;">
                <div style="position:relative; flex:1; min-width:220px; max-width:340px;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.85rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/kode barang..."
                        style="width:100%; padding:0.55rem 0.9rem 0.55rem 2.2rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem;">
                </div>
                <select name="kategori" class="form-control form-select" style="width:220px;">
                    <option value="">Semua Kategori</option>
                    @foreach($kategoris as $k)<option value="{{ $k }}" {{ request('kategori') == $k ? 'selected' : '' }}>{{ $k }}</option>@endforeach
                </select>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request('search') || request('kategori'))
                <a href="{{ route('barang.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>Kode</th>
                        <th>Nama Material</th>
                        <th>Kategori</th>
                        <th>Satuan</th>
                        <th>Harga Satuan</th>
                        <th>Stok</th>
                        <th>Min. Stok</th>
                        <th>Status</th>
                        <th width="110">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $i => $b)
                    @php $isKritis = $b->isKritis(); @endphp
                    <tr style="{{ $isKritis ? 'background:#fff5f5;' : '' }}">
                        <td style="color:#94a3b8;">{{ $barangs->firstItem() + $i }}</td>
                        <td><span class="badge badge-primary" style="font-family:monospace;">{{ $b->IdBarang }}</span></td>
                        <td style="font-weight:600; max-width:200px;">{{ $b->NamaBarang }}</td>
                        <td><span class="badge badge-secondary" style="font-size:0.72rem;">{{ $b->Kategori ?? '-' }}</span></td>
                        <td>{{ $b->Satuan }}</td>
                        <td>Rp {{ number_format($b->HargaSatuan, 0, ',', '.') }}</td>
                        <td style="font-weight:700; color:{{ $isKritis ? '#dc2626' : '#16a34a' }};">{{ number_format($b->JumlahStok) }}</td>
                        <td style="color:#64748b;">{{ $b->stokMinimum?->StokMinimum ?? 10 }}</td>
                        <td>
                            @if($b->JumlahStok == 0)
                                <span class="badge badge-danger">Habis</span>
                            @elseif($isKritis)
                                <span class="badge badge-warning">Kritis</span>
                            @else
                                <span class="badge badge-success">Normal</span>
                            @endif
                        </td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('barang.edit', $b->IdBarang) }}" class="btn btn-warning btn-sm btn-icon" title="Edit"><i class="fas fa-pen"></i></a>
                                <form method="POST" action="{{ route('barang.destroy', $b->IdBarang) }}"
                                    onsubmit="return confirm('Hapus barang {{ $b->NamaBarang }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus"><i class="fas fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="10" style="text-align:center; padding:3rem; color:#94a3b8;"><i class="fas fa-boxes-stacking" style="font-size:2rem; display:block; margin-bottom:0.75rem;"></i>Belum ada data barang</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($barangs->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.82rem; color:#64748b;">Menampilkan {{ $barangs->firstItem() }}–{{ $barangs->lastItem() }} dari {{ $barangs->total() }} data</span>
            <div class="pagination">{{ $barangs->links() }}</div>
        </div>
        @endif
    </div>
</div>
@endsection

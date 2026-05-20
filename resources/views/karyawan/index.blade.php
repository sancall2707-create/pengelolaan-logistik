@extends('layouts.app')
@section('title', 'Data Karyawan')
@section('breadcrumb', 'Master Data / Karyawan')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-users"></i> Daftar Karyawan</h5>
        <a href="{{ route('karyawan.create') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-plus"></i> Tambah Karyawan
        </a>
    </div>
    <div class="card-body" style="padding:0;">
        <!-- Search -->
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
            <form method="GET" style="display:flex; gap:0.75rem; align-items:center;">
                <div style="position:relative; flex:1; max-width:360px;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.85rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau No. Karyawan..."
                        style="width:100%; padding:0.55rem 0.9rem 0.55rem 2.2rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem;">
                </div>
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i> Cari</button>
                @if(request('search'))
                <a href="{{ route('karyawan.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th width="50">No</th>
                        <th>No. Karyawan</th>
                        <th>Nama Karyawan</th>
                        <th>Jabatan</th>
                        <th>Terdaftar</th>
                        <th width="130">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($karyawans as $i => $k)
                    <tr>
                        <td style="color:#94a3b8;">{{ $karyawans->firstItem() + $i }}</td>
                        <td><span class="badge badge-primary">{{ $k->NoKaryawan }}</span></td>
                        <td style="font-weight:600;">{{ $k->NamaKaryawan }}</td>
                        <td>{{ $k->Jabatan }}</td>
                        <td style="color:#64748b; font-size:0.8rem;">{{ $k->created_at ? $k->created_at->format('d M Y') : '-' }}</td>
                        <td>
                            <div style="display:flex; gap:6px;">
                                <a href="{{ route('karyawan.edit', $k->NoKaryawan) }}" class="btn btn-warning btn-sm btn-icon" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>
                                <form method="POST" action="{{ route('karyawan.destroy', $k->NoKaryawan) }}"
                                    onsubmit="return confirm('Hapus karyawan {{ $k->NamaKaryawan }}?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm btn-icon" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center; padding:3rem; color:#94a3b8;">
                            <i class="fas fa-users" style="font-size:2rem; display:block; margin-bottom:0.75rem;"></i>
                            Belum ada data karyawan
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($karyawans->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.82rem; color:#64748b;">
                Menampilkan {{ $karyawans->firstItem() }}–{{ $karyawans->lastItem() }} dari {{ $karyawans->total() }} data
            </span>
            <div class="pagination">{{ $karyawans->links() }}</div>
        </div>
        @endif
    </div>
</div>
@endsection

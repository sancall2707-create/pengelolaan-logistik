@extends('layouts.app')
@section('title', 'Manajemen Invoice')
@section('breadcrumb', 'Invoice & Laporan / Invoice')

@section('content')
<div class="card">
    <div class="card-header">
        <h5><i class="fas fa-file-invoice"></i> Daftar Invoice</h5>
    </div>
    <div class="card-body" style="padding:0;">
        <!-- Filter -->
        <div style="padding:1.25rem 1.5rem; border-bottom:1px solid #e2e8f0;">
            <form method="GET" style="display:flex; gap:0.75rem; flex-wrap:wrap; align-items:center;">
                <div style="position:relative; flex:1; min-width:180px; max-width:280px;">
                    <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94a3b8; font-size:0.85rem;"></i>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="No. Invoice / Faktur / Karyawan..."
                        style="width:100%; padding:0.55rem 0.9rem 0.55rem 2.2rem; border:1.5px solid #e2e8f0; border-radius:8px; font-size:0.875rem;">
                </div>
                <select name="status" class="form-control form-select" style="width:160px;">
                    @foreach($statusList as $s)<option value="{{ $s }}" {{ request('status')==$s?'selected':'' }}>{{ $s }}</option>@endforeach
                </select>
                <input type="date" name="dari" value="{{ request('dari') }}" class="form-control" style="width:155px;">
                <input type="date" name="sampai" value="{{ request('sampai') }}" class="form-control" style="width:155px;">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-filter"></i> Filter</button>
                @if(request()->anyFilled(['search','status','dari','sampai']))
                <a href="{{ route('invoice.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-xmark"></i> Reset</a>
                @endif
            </form>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th>No. Invoice</th>
                        <th>No. Faktur</th>
                        <th>Tanggal</th>
                        <th>Karyawan Penerima</th>
                        <th>Total Nilai</th>
                        <th>Status</th>
                        <th>Diterbitkan Oleh</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invoices as $inv)
                    @php
                        $totalNilai = $inv->barangKeluar?->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan) ?? 0;
                        $badgeClass = match($inv->StatusInvoice) {
                            'Draft' => 'badge-secondary',
                            'Diterbitkan' => 'badge-info',
                            'Disetujui' => 'badge-success',
                            'Ditolak' => 'badge-danger',
                            default => 'badge-secondary'
                        };
                    @endphp
                    <tr>
                        <td><span class="badge badge-primary" style="font-family:monospace;">{{ $inv->NoInvoice }}</span></td>
                        <td><span class="badge badge-warning" style="font-family:monospace; font-size:0.72rem;">{{ $inv->NoFaktur }}</span></td>
                        <td>{{ $inv->TglInvoice->format('d M Y') }}</td>
                        <td>
                            <div style="font-weight:600;">{{ $inv->barangKeluar?->karyawan?->NamaKaryawan ?? '-' }}</div>
                            <div style="font-size:0.75rem; color:#64748b;">{{ $inv->barangKeluar?->karyawan?->Jabatan }}</div>
                        </td>
                        <td style="font-weight:600;">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                        <td><span class="badge {{ $badgeClass }}">{{ $inv->StatusInvoice }}</span></td>
                        <td style="font-size:0.8rem; color:#64748b;">{{ $inv->pengguna?->NamaPengguna }}</td>
                        <td>
                            <div style="display:flex; gap:5px; flex-wrap:wrap;">
                                <a href="{{ route('invoice.show', $inv->NoInvoice) }}" class="btn btn-outline btn-sm btn-icon" title="Detail"><i class="fas fa-eye"></i></a>
                                <a href="{{ route('invoice.pdf', $inv->NoInvoice) }}" class="btn btn-outline btn-sm btn-icon" title="Download PDF" style="color:#dc2626;"><i class="fas fa-file-pdf"></i></a>
                                @if(auth()->user()->Role === 'admin' && $inv->StatusInvoice === 'Draft')
                                <form method="POST" action="{{ route('invoice.terbitkan', $inv->NoInvoice) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-primary btn-sm" title="Terbitkan" onclick="return confirm('Terbitkan invoice ini?')">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </form>
                                @endif
                                @if(auth()->user()->Role === 'manager' && $inv->StatusInvoice === 'Diterbitkan')
                                <button onclick="showApprovalModal('{{ $inv->NoInvoice }}', 'setujui')" class="btn btn-success btn-sm" title="Setujui"><i class="fas fa-check"></i></button>
                                <button onclick="showApprovalModal('{{ $inv->NoInvoice }}', 'tolak')" class="btn btn-danger btn-sm" title="Tolak"><i class="fas fa-xmark"></i></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="8" style="text-align:center; padding:3rem; color:#94a3b8;"><i class="fas fa-file-invoice" style="font-size:2rem; display:block; margin-bottom:0.75rem;"></i>Belum ada data invoice</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($invoices->hasPages())
        <div style="padding:1rem 1.5rem; border-top:1px solid #e2e8f0; display:flex; justify-content:space-between; align-items:center;">
            <span style="font-size:0.82rem; color:#64748b;">Menampilkan {{ $invoices->firstItem() }}–{{ $invoices->lastItem() }} dari {{ $invoices->total() }} invoice</span>
            <div class="pagination">{{ $invoices->links() }}</div>
        </div>
        @endif
    </div>
</div>

<!-- Approval Modal -->
<div id="approvalModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; display:none; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; padding:2rem; width:100%; max-width:440px; margin:1rem;">
        <h5 style="margin-bottom:1rem; font-size:1rem; font-weight:700;" id="modalTitle">Approval Invoice</h5>
        <form id="approvalForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Catatan Manager (opsional)</label>
                <textarea name="CatatanManager" class="form-control" rows="3" placeholder="Tambahkan catatan..."></textarea>
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary" id="approvalSubmitBtn">Konfirmasi</button>
                <button type="button" onclick="closeModal()" class="btn btn-outline">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showApprovalModal(id, action) {
    const modal = document.getElementById('approvalModal');
    const form = document.getElementById('approvalForm');
    const title = document.getElementById('modalTitle');
    const btn = document.getElementById('approvalSubmitBtn');
    form.action = `/invoice/${id}/${action}`;
    title.textContent = action === 'setujui' ? 'Setujui Invoice' : 'Tolak Invoice';
    btn.textContent = action === 'setujui' ? 'Setujui' : 'Tolak';
    btn.className = action === 'setujui' ? 'btn btn-success' : 'btn btn-danger';
    modal.style.display = 'flex';
}
function closeModal() { document.getElementById('approvalModal').style.display = 'none'; }
document.getElementById('approvalModal')?.addEventListener('click', function(e) { if (e.target === this) closeModal(); });
</script>
@endpush
@endsection

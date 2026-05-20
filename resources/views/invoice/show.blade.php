@extends('layouts.app')
@section('title', 'Detail Invoice')
@section('breadcrumb', 'Invoice / Detail')

@section('content')
<div style="max-width:860px;">
    <!-- Header Actions -->
    <div style="display:flex; gap:0.75rem; align-items:center; margin-bottom:1.25rem; flex-wrap:wrap;">
        <a href="{{ route('invoice.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
        <a href="{{ route('invoice.pdf', $invoice->NoInvoice) }}" class="btn btn-danger btn-sm"><i class="fas fa-file-pdf"></i> Download PDF</a>
        @if(auth()->user()->Role === 'admin' && $invoice->StatusInvoice === 'Draft')
        <a href="{{ route('invoice.edit', $invoice->NoInvoice) }}" class="btn btn-warning btn-sm"><i class="fas fa-pen"></i> Edit Draft</a>
        <form method="POST" action="{{ route('invoice.terbitkan', $invoice->NoInvoice) }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-primary btn-sm" onclick="return confirm('Terbitkan invoice ini?')"><i class="fas fa-paper-plane"></i> Terbitkan</button>
        </form>
        @endif
        @if(auth()->user()->Role === 'manager' && $invoice->StatusInvoice === 'Diterbitkan')
        <button onclick="showModal('setujui')" class="btn btn-success btn-sm"><i class="fas fa-check"></i> Setujui</button>
        <button onclick="showModal('tolak')" class="btn btn-danger btn-sm"><i class="fas fa-xmark"></i> Tolak</button>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <!-- Invoice Header -->
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:2rem; padding-bottom:1.5rem; border-bottom:2px solid #e2e8f0; flex-wrap:wrap; gap:1rem;">
                <div>
                    <div style="display:flex; align-items:center; gap:12px; margin-bottom:0.75rem;">
                        <div style="width:48px; height:48px; background:#1a3a5c; border-radius:12px; display:flex; align-items:center; justify-content:center; color:#f59e0b; font-weight:800; font-size:1.1rem;">BK</div>
                        <div>
                            <div style="font-weight:800; font-size:1.1rem; color:#1a3a5c;">PT Bumi Karsa</div>
                            <div style="font-size:0.8rem; color:#64748b;">Proyek RS Muhammad Husein Palembang</div>
                        </div>
                    </div>
                    <div style="font-size:0.8rem; color:#64748b;">Dokumen Internal – Sistem Logistik Proyek</div>
                </div>
                <div style="text-align:right;">
                    <div style="font-size:1.4rem; font-weight:800; color:#1a3a5c; font-family:monospace;">{{ $invoice->NoInvoice }}</div>
                    <div style="font-size:0.8rem; color:#64748b; margin-top:4px;">Tanggal: {{ $invoice->TglInvoice->format('d F Y') }}</div>
                    @php
                    $badgeClass = match($invoice->StatusInvoice) {
                        'Draft' => 'background:#f1f5f9; color:#475569;',
                        'Diterbitkan' => 'background:#dbeafe; color:#1d4ed8;',
                        'Disetujui' => 'background:#dcfce7; color:#15803d;',
                        'Ditolak' => 'background:#fee2e2; color:#b91c1c;',
                        default => ''
                    };
                    @endphp
                    <div style="margin-top:8px; display:inline-block; padding:0.35rem 1rem; border-radius:50px; font-size:0.82rem; font-weight:700; {{ $badgeClass }}">
                        {{ $invoice->StatusInvoice }}
                    </div>
                </div>
            </div>

            <!-- Invoice Info -->
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:1.5rem; margin-bottom:2rem;">
                <div>
                    <div style="font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#94a3b8; letter-spacing:1px; margin-bottom:0.5rem;">Karyawan Penerima</div>
                    <div style="font-weight:700;">{{ $invoice->barangKeluar?->karyawan?->NamaKaryawan ?? '-' }}</div>
                    <div style="font-size:0.85rem; color:#64748b;">{{ $invoice->barangKeluar?->karyawan?->Jabatan }}</div>
                    <div style="font-size:0.8rem; color:#94a3b8;">{{ $invoice->barangKeluar?->karyawan?->NoKaryawan }}</div>
                </div>
                <div>
                    <div style="font-size:0.75rem; font-weight:600; text-transform:uppercase; color:#94a3b8; letter-spacing:1px; margin-bottom:0.5rem;">Info Transaksi</div>
                    <div style="font-size:0.875rem;">No. Faktur: <strong>{{ $invoice->NoFaktur }}</strong></div>
                    <div style="font-size:0.875rem;">Tgl Keluar: <strong>{{ $invoice->barangKeluar?->TglKeluar?->format('d M Y') }}</strong></div>
                    <div style="font-size:0.875rem;">Dibuat oleh: <strong>{{ $invoice->pengguna?->NamaPengguna }}</strong></div>
                </div>
            </div>

            <!-- Detail Barang -->
            <div style="overflow-x:auto; margin-bottom:1.5rem;">
                <table style="width:100%; border-collapse:collapse; font-size:0.875rem;">
                    <thead>
                        <tr style="background:#f8fafc;">
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:left; font-weight:600; color:#475569;">No</th>
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:left; font-weight:600; color:#475569;">Kode</th>
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:left; font-weight:600; color:#475569;">Nama Material</th>
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:center; font-weight:600; color:#475569;">Satuan</th>
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:right; font-weight:600; color:#475569;">Jumlah</th>
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:right; font-weight:600; color:#475569;">Harga Satuan</th>
                            <th style="padding:0.75rem; border:1px solid #e2e8f0; text-align:right; font-weight:600; color:#475569;">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($invoice->barangKeluar?->details ?? [] as $i => $d)
                        <tr>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; color:#94a3b8;">{{ $i + 1 }}</td>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; font-family:monospace; font-size:0.82rem;">{{ $d->IdBarang }}</td>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; font-weight:600;">{{ $d->barang?->NamaBarang }}</td>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; text-align:center;">{{ $d->barang?->Satuan }}</td>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; text-align:right; font-weight:700;">{{ number_format($d->Jumlah) }}</td>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; text-align:right;">Rp {{ number_format($d->HargaSatuan, 0, ',', '.') }}</td>
                            <td style="padding:0.75rem; border:1px solid #e2e8f0; text-align:right; font-weight:700;">Rp {{ number_format($d->Jumlah * $d->HargaSatuan, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        @php $total = $invoice->barangKeluar?->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan) ?? 0; @endphp
                        <tr style="background:#f8fafc;">
                            <td colspan="6" style="padding:0.85rem; border:1px solid #e2e8f0; text-align:right; font-weight:700;">TOTAL NILAI</td>
                            <td style="padding:0.85rem; border:1px solid #e2e8f0; text-align:right; font-weight:800; font-size:1.05rem; color:#1a3a5c;">Rp {{ number_format($total, 0, ',', '.') }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            @if($invoice->CatatanManager)
            <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:10px; padding:1rem; margin-bottom:1.25rem;">
                <div style="font-size:0.8rem; font-weight:700; color:#92400e; margin-bottom:0.4rem;"><i class="fas fa-comment"></i> Catatan Manager</div>
                <div style="font-size:0.875rem; color:#78350f;">{{ $invoice->CatatanManager }}</div>
                @if($invoice->TglDisetujui)
                <div style="font-size:0.75rem; color:#a16207; margin-top:0.4rem;">Disetujui pada: {{ $invoice->TglDisetujui->format('d M Y H:i') }}</div>
                @endif
            </div>
            @endif
        </div>
    </div>
</div>

<!-- Modal Approval -->
<div id="approvalModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.5); z-index:1000; align-items:center; justify-content:center;">
    <div style="background:white; border-radius:16px; padding:2rem; width:100%; max-width:440px; margin:1rem;">
        <h5 style="margin-bottom:1rem; font-size:1rem; font-weight:700;" id="modalTitle">Approval Invoice</h5>
        <form id="approvalForm" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Catatan Manager (opsional)</label>
                <textarea name="CatatanManager" class="form-control" rows="3" placeholder="Tambahkan catatan..."></textarea>
            </div>
            <div style="display:flex; gap:0.75rem; margin-top:1rem;">
                <button type="submit" class="btn btn-primary" id="submitBtn">Konfirmasi</button>
                <button type="button" onclick="closeModal()" class="btn btn-outline">Batal</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function showModal(action) {
    const modal = document.getElementById('approvalModal');
    const form = document.getElementById('approvalForm');
    const title = document.getElementById('modalTitle');
    const btn = document.getElementById('submitBtn');
    form.action = `/invoice/{{ $invoice->NoInvoice }}/${action}`;
    title.textContent = action === 'setujui' ? 'Setujui Invoice' : 'Tolak Invoice';
    btn.textContent = action === 'setujui' ? 'Setujui' : 'Tolak';
    btn.className = action === 'setujui' ? 'btn btn-success' : 'btn btn-danger';
    modal.style.display = 'flex';
}
function closeModal() { document.getElementById('approvalModal').style.display = 'none'; }
</script>
@endpush
@endsection

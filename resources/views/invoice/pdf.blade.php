<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Invoice {{ $invoice->NoInvoice }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 0; padding: 20px; }
        .header { display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 24px; padding-bottom: 16px; border-bottom: 2px solid #1a3a5c; }
        .company-name { font-size: 18px; font-weight: bold; color: #1a3a5c; }
        .company-sub { font-size: 10px; color: #64748b; margin-top: 4px; }
        .invoice-title { text-align: right; }
        .invoice-no { font-size: 16px; font-weight: bold; color: #1a3a5c; font-family: monospace; }
        .status-badge { display: inline-block; padding: 4px 12px; border-radius: 50px; font-size: 10px; font-weight: bold; margin-top: 6px; }
        .status-disetujui { background: #dcfce7; color: #15803d; }
        .status-diterbitkan { background: #dbeafe; color: #1d4ed8; }
        .status-draft { background: #f1f5f9; color: #475569; }
        .info-grid { display: flex; gap: 40px; margin-bottom: 20px; }
        .info-block .label { font-size: 9px; text-transform: uppercase; color: #94a3b8; letter-spacing: 1px; margin-bottom: 4px; font-weight: bold; }
        .info-block .value { font-weight: bold; font-size: 11px; }
        .info-block .sub { font-size: 10px; color: #64748b; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead th { background: #1a3a5c; color: white; padding: 8px 10px; text-align: left; font-size: 10px; font-weight: bold; }
        thead th.right { text-align: right; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #e2e8f0; font-size: 11px; }
        tbody td.right { text-align: right; }
        tbody tr:nth-child(even) { background: #f8fafc; }
        tfoot td { padding: 8px 10px; font-weight: bold; border-top: 2px solid #1a3a5c; }
        tfoot td.right { text-align: right; font-size: 13px; color: #1a3a5c; }
        .catatan { background: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; padding: 10px; margin-top: 16px; }
        .catatan-title { font-weight: bold; font-size: 10px; color: #92400e; margin-bottom: 4px; }
        .footer { margin-top: 30px; border-top: 1px solid #e2e8f0; padding-top: 16px; display: flex; justify-content: space-between; font-size: 10px; color: #94a3b8; }
        .signature-area { margin-top: 40px; display: flex; justify-content: space-between; }
        .sign-box { text-align: center; width: 160px; }
        .sign-line { border-top: 1px solid #1e293b; margin-top: 50px; padding-top: 6px; font-size: 10px; color: #475569; }
    </style>
</head>
<body>
    <div class="header">
        <div>
            <div class="company-name">PT Bumi Karsa</div>
            <div class="company-sub">Proyek RS Muhammad Husein Palembang</div>
            <div class="company-sub">Sistem Pengelolaan Logistik Proyek Konstruksi</div>
        </div>
        <div class="invoice-title">
            <div style="font-size:10px; color:#94a3b8; text-transform:uppercase; letter-spacing:1px;">INVOICE</div>
            <div class="invoice-no">{{ $invoice->NoInvoice }}</div>
            <div style="font-size:10px; color:#64748b; margin-top:4px;">Tanggal: {{ $invoice->TglInvoice->format('d F Y') }}</div>
            @php
            $statusStyle = match($invoice->StatusInvoice) { 'Disetujui' => 'status-disetujui', 'Diterbitkan' => 'status-diterbitkan', default => 'status-draft' };
            @endphp
            <div class="status-badge {{ $statusStyle }}">{{ $invoice->StatusInvoice }}</div>
        </div>
    </div>

    <div class="info-grid">
        <div class="info-block">
            <div class="label">Karyawan Penerima</div>
            <div class="value">{{ $invoice->barangKeluar?->karyawan?->NamaKaryawan ?? '-' }}</div>
            <div class="sub">{{ $invoice->barangKeluar?->karyawan?->Jabatan }}</div>
            <div class="sub">{{ $invoice->barangKeluar?->karyawan?->NoKaryawan }}</div>
        </div>
        <div class="info-block">
            <div class="label">Detail Faktur</div>
            <div class="value">No. Faktur: {{ $invoice->NoFaktur }}</div>
            <div class="sub">Tgl Keluar: {{ $invoice->barangKeluar?->TglKeluar?->format('d M Y') }}</div>
        </div>
        <div class="info-block">
            <div class="label">Diterbitkan Oleh</div>
            <div class="value">{{ $invoice->pengguna?->NamaPengguna }}</div>
            @if($invoice->TglDisetujui)
            <div class="sub">Disetujui: {{ $invoice->TglDisetujui->format('d M Y H:i') }}</div>
            @endif
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th width="90">Kode</th>
                <th>Nama Material</th>
                <th width="60" class="right">Satuan</th>
                <th width="60" class="right">Jumlah</th>
                <th width="100" class="right">Harga Satuan</th>
                <th width="110" class="right">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoice->barangKeluar?->details ?? [] as $i => $d)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-family:monospace;">{{ $d->IdBarang }}</td>
                <td>{{ $d->barang?->NamaBarang }}</td>
                <td class="right">{{ $d->barang?->Satuan }}</td>
                <td class="right">{{ number_format($d->Jumlah) }}</td>
                <td class="right">Rp {{ number_format($d->HargaSatuan, 0, ',', '.') }}</td>
                <td class="right">Rp {{ number_format($d->Jumlah * $d->HargaSatuan, 0, ',', '.') }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            @php $total = $invoice->barangKeluar?->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan) ?? 0; @endphp
            <tr>
                <td colspan="6" style="text-align:right;">TOTAL NILAI PENGELUARAN</td>
                <td class="right">Rp {{ number_format($total, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    @if($invoice->CatatanManager)
    <div class="catatan">
        <div class="catatan-title">Catatan Manager</div>
        <div>{{ $invoice->CatatanManager }}</div>
    </div>
    @endif

    <div class="signature-area">
        <div class="sign-box">
            <div style="font-size:10px; color:#64748b;">Dibuat oleh,</div>
            <div class="sign-line">{{ $invoice->pengguna?->NamaPengguna }}<br>(Kepala Logistik)</div>
        </div>
        <div class="sign-box">
            <div style="font-size:10px; color:#64748b;">Disetujui oleh,</div>
            <div class="sign-line">Manager Proyek<br>(PT Bumi Karsa)</div>
        </div>
    </div>

    <div class="footer">
        <div>Dicetak pada: {{ now()->format('d M Y H:i') }}</div>
        <div>PT Bumi Karsa – Sistem Pengelolaan Logistik Proyek Konstruksi</div>
    </div>
</body>
</html>

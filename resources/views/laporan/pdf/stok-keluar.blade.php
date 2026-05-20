<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Stok Keluar</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a3a5c; padding-bottom: 12px; }
        .header h2 { color: #1a3a5c; font-size: 14px; margin: 0 0 4px; }
        .header p { color: #64748b; margin: 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a3a5c; color: white; padding: 7px 8px; text-align: left; font-size: 9px; }
        td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) td { background: #f8fafc; }
        tfoot td { font-weight: bold; border-top: 2px solid #1a3a5c; background: #f8fafc; }
        .footer { margin-top: 20px; font-size: 9px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 10px; }
    </style>
</head>
<body>
    <div class="header">
        <h2>LAPORAN STOK KELUAR – PT BUMI KARSA</h2>
        <p>Proyek RS Muhammad Husein Palembang</p>
        <p>Periode: {{ \Carbon\Carbon::parse($dari)->format('d F Y') }} s/d {{ \Carbon\Carbon::parse($sampai)->format('d F Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>No. Faktur</th>
                <th>Tanggal</th>
                <th>Karyawan</th>
                <th>Detail Material</th>
                <th style="text-align:right;">Total Qty</th>
                <th style="text-align:right;">Total Nilai</th>
                <th>Status Invoice</th>
            </tr>
        </thead>
        <tbody>
            @foreach($data as $i => $s)
            @php $totalNilai = $s->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan); @endphp
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-family:monospace;">{{ $s->NoFaktur }}</td>
                <td>{{ $s->TglKeluar->format('d/m/Y') }}</td>
                <td>{{ $s->karyawan?->NamaKaryawan ?? '-' }}</td>
                <td>@foreach($s->details as $d){{ $d->barang?->NamaBarang }} ({{ $d->Jumlah }} {{ $d->barang?->Satuan }}); @endforeach</td>
                <td style="text-align:right;">{{ number_format($s->details->sum('Jumlah')) }}</td>
                <td style="text-align:right;">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
                <td>{{ $s->invoice?->StatusInvoice ?? '-' }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="5" style="text-align:right;">TOTAL</td>
                <td style="text-align:right;">{{ number_format($data->sum(fn($s) => $s->details->sum('Jumlah'))) }}</td>
                <td style="text-align:right;">Rp {{ number_format($data->sum(fn($s) => $s->details->sum(fn($d) => $d->Jumlah * $d->HargaSatuan)), 0, ',', '.') }}</td>
                <td></td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">Dicetak pada: {{ now()->format('d M Y H:i') }} – PT Bumi Karsa Sistem Pengelolaan Logistik</div>
</body>
</html>

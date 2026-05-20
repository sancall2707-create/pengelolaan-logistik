<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Rekap Bulanan</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 10px; margin: 0; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a3a5c; padding-bottom: 12px; }
        .header h2 { color: #1a3a5c; font-size: 14px; margin: 0 0 4px; }
        .header p { color: #64748b; margin: 0; font-size: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { background: #1a3a5c; color: white; padding: 7px 8px; text-align: left; font-size: 9px; }
        th.right { text-align: right; }
        td { padding: 6px 8px; border-bottom: 1px solid #e2e8f0; font-size: 10px; }
        tr:nth-child(even) td { background: #f8fafc; }
        tfoot td { font-weight: bold; border-top: 2px solid #1a3a5c; background: #f8fafc; }
        .footer { margin-top: 20px; font-size: 9px; color: #94a3b8; text-align: center; border-top: 1px solid #e2e8f0; padding-top: 10px; }
        .in { color: #16a34a; }
        .out { color: #dc2626; }
    </style>
</head>
<body>
    <div class="header">
        <h2>REKAP STOK BULANAN – PT BUMI KARSA</h2>
        <p>Proyek RS Muhammad Husein Palembang</p>
        <p>Periode: {{ $dari->format('d F Y') }} s/d {{ $sampai->format('d F Y') }}</p>
    </div>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama Material</th>
                <th>Satuan</th>
                <th class="right">Stok Awal</th>
                <th class="right">Masuk</th>
                <th class="right">Keluar</th>
                <th class="right">Stok Akhir</th>
            </tr>
        </thead>
        <tbody>
            @foreach($barangs as $i => $b)
            <tr>
                <td>{{ $i + 1 }}</td>
                <td style="font-family:monospace;">{{ $b['IdBarang'] }}</td>
                <td>{{ $b['NamaBarang'] }}</td>
                <td>{{ $b['Satuan'] }}</td>
                <td style="text-align:right;">{{ number_format($b['StokAwal']) }}</td>
                <td style="text-align:right;" class="in">+{{ number_format($b['Masuk']) }}</td>
                <td style="text-align:right;" class="out">-{{ number_format($b['Keluar']) }}</td>
                <td style="text-align:right; font-weight:bold;">{{ number_format($b['StokAkhir']) }}</td>
            </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right;">TOTAL</td>
                <td style="text-align:right;">{{ number_format(collect($barangs)->sum('StokAwal')) }}</td>
                <td style="text-align:right;" class="in">+{{ number_format(collect($barangs)->sum('Masuk')) }}</td>
                <td style="text-align:right;" class="out">-{{ number_format(collect($barangs)->sum('Keluar')) }}</td>
                <td style="text-align:right;">{{ number_format(collect($barangs)->sum('StokAkhir')) }}</td>
            </tr>
        </tfoot>
    </table>
    <div class="footer">Dicetak pada: {{ now()->format('d M Y H:i') }} – PT Bumi Karsa Sistem Pengelolaan Logistik</div>
</body>
</html>

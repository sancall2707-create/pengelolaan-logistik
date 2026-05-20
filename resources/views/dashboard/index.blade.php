@extends('layouts.app')
@section('title', 'Dashboard')
@section('breadcrumb', 'Beranda / Dashboard')

@push('styles')
<style>
.chart-container { position: relative; height: 280px; }
.stok-kritis-item {
    display: flex; align-items: center; gap: 12px;
    padding: 0.75rem 0; border-bottom: 1px solid #f1f5f9;
}
.stok-kritis-item:last-child { border-bottom: none; }
.stok-kritis-bar-wrap { flex: 1; background: #f1f5f9; border-radius: 50px; height: 6px; }
.stok-kritis-bar { height: 6px; border-radius: 50px; }
.inv-summary { display: flex; gap: 1rem; flex-wrap: wrap; }
.inv-sum-item { flex: 1; min-width: 80px; text-align: center; padding: 1rem; background: #f8fafc; border-radius: 10px; }
.inv-sum-item .is-num { font-size: 1.5rem; font-weight: 800; line-height: 1; margin-bottom: 4px; }
.inv-sum-item .is-lbl { font-size: 0.75rem; color: #64748b; }
</style>
@endpush

@section('content')

<!-- KPI CARDS -->
<div class="kpi-grid">
    <div class="kpi-card">
        <div class="kpi-icon" style="background:#eff6ff; color:#2563eb;"><i class="fas fa-boxes-stacking"></i></div>
        <div class="kpi-body">
            <div class="kpi-val">{{ $totalBarang }}</div>
            <div class="kpi-label">Total Jenis Barang</div>
            <div class="kpi-sub">Total stok: {{ number_format($totalStok) }} unit</div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="background:#f0fdf4; color:#16a34a;"><i class="fas fa-arrow-down-to-bracket"></i></div>
        <div class="kpi-body">
            <div class="kpi-val">{{ number_format($totalMasukBulanIni) }}</div>
            <div class="kpi-label">Stok Masuk Bulan Ini</div>
            <div class="kpi-sub">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="background:#fef2f2; color:#dc2626;"><i class="fas fa-arrow-up-from-bracket"></i></div>
        <div class="kpi-body">
            <div class="kpi-val">{{ number_format($totalKeluarBulanIni) }}</div>
            <div class="kpi-label">Stok Keluar Bulan Ini</div>
            <div class="kpi-sub">{{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="kpi-card">
        <div class="kpi-icon" style="background:#fff7ed; color:#ea580c;"><i class="fas fa-triangle-exclamation"></i></div>
        <div class="kpi-body">
            <div class="kpi-val">{{ $stokKritis->count() }}</div>
            <div class="kpi-label">Item Stok Kritis</div>
            <div class="kpi-sub">{{ $invoicePending }} invoice menunggu</div>
        </div>
    </div>
</div>

<!-- CHARTS ROW -->
<div style="display:grid; grid-template-columns: 2fr 1fr; gap:1.25rem; margin-bottom:1.25rem;">
    <!-- Tren Chart -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-chart-line"></i> Tren Stok Masuk vs Keluar (30 Hari Terakhir)</h5>
        </div>
        <div class="card-body">
            <div class="chart-container">
                <canvas id="trenChart"></canvas>
            </div>
        </div>
    </div>
    <!-- Invoice Summary -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-file-invoice"></i> Status Invoice</h5>
            <a href="{{ route('invoice.index') }}" style="font-size:0.8rem; color:#2563a8; text-decoration:none;">Lihat Semua</a>
        </div>
        <div class="card-body">
            <div class="inv-summary">
                <div class="inv-sum-item">
                    <div class="is-num" style="color:#64748b;">{{ $invoiceDraft }}</div>
                    <div class="is-lbl">Draft</div>
                </div>
                <div class="inv-sum-item">
                    <div class="is-num" style="color:#2563a8;">{{ $invoicePending }}</div>
                    <div class="is-lbl">Diterbitkan</div>
                </div>
                <div class="inv-sum-item">
                    <div class="is-num" style="color:#16a34a;">{{ $invoiceDisetujui }}</div>
                    <div class="is-lbl">Disetujui</div>
                </div>
            </div>
            <div class="chart-container" style="height:180px; margin-top:1rem;">
                <canvas id="invoiceChart"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- BOTTOM ROW -->
<div style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:1.25rem;">
    <!-- Top 5 Barang -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-ranking-star"></i> Top 5 Paling Banyak Digunakan</h5>
        </div>
        <div class="card-body" style="padding:1rem;">
            <div class="chart-container" style="height:230px;">
                <canvas id="top5Chart"></canvas>
            </div>
        </div>
    </div>

    <!-- Distribusi per Karyawan -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-users"></i> Distribusi per Karyawan</h5>
        </div>
        <div class="card-body" style="padding:1rem;">
            <div class="chart-container" style="height:230px;">
                <canvas id="karyawanChart"></canvas>
            </div>
        </div>
    </div>

    <!-- Stok Kritis -->
    <div class="card">
        <div class="card-header">
            <h5><i class="fas fa-triangle-exclamation" style="color:#dc2626;"></i> Stok Kritis</h5>
            @if(auth()->user()->Role === 'admin')
            <a href="{{ route('barang.index') }}" style="font-size:0.8rem; color:#2563a8; text-decoration:none;">Kelola Barang</a>
            @endif
        </div>
        <div class="card-body" style="padding:0.75rem 1.25rem;">
            @forelse($stokKritis->take(6) as $b)
            @php $min = $b->stokMinimum?->StokMinimum ?? 10; $pct = $min > 0 ? min(100, ($b->JumlahStok / $min) * 100) : 0; @endphp
            <div class="stok-kritis-item">
                <div style="flex:1; min-width:0;">
                    <div style="font-size:0.82rem; font-weight:600; white-space:nowrap; overflow:hidden; text-overflow:ellipsis;">{{ $b->NamaBarang }}</div>
                    <div style="font-size:0.75rem; color:#64748b;">Stok: {{ $b->JumlahStok }} / Min: {{ $min }} {{ $b->Satuan }}</div>
                    <div class="stok-kritis-bar-wrap" style="margin-top:5px;">
                        <div class="stok-kritis-bar" style="width:{{ $pct }}%; background:{{ $pct < 30 ? '#ef4444' : '#f59e0b' }};"></div>
                    </div>
                </div>
                <span class="badge {{ $b->JumlahStok == 0 ? 'badge-danger' : 'badge-warning' }}" style="font-size:0.7rem;">
                    {{ $b->JumlahStok == 0 ? 'Habis' : 'Kritis' }}
                </span>
            </div>
            @empty
            <div style="text-align:center; padding:2rem; color:#64748b;">
                <i class="fas fa-check-circle" style="font-size:2rem; color:#16a34a; display:block; margin-bottom:0.5rem;"></i>
                Semua stok dalam kondisi aman
            </div>
            @endforelse
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
const trenData = @json($tren);
const top5 = @json($top5Barang);
const distribusi = @json($distribusiKaryawan);

// Tren Chart
new Chart(document.getElementById('trenChart'), {
    type: 'line',
    data: {
        labels: trenData.map(d => {
            const dt = new Date(d.date);
            return (dt.getDate()) + '/' + (dt.getMonth()+1);
        }),
        datasets: [
            {
                label: 'Masuk',
                data: trenData.map(d => d.masuk),
                borderColor: '#16a34a', backgroundColor: 'rgba(22,163,74,0.08)',
                fill: true, tension: 0.4, borderWidth: 2, pointRadius: 2,
            },
            {
                label: 'Keluar',
                data: trenData.map(d => d.keluar),
                borderColor: '#dc2626', backgroundColor: 'rgba(220,38,38,0.08)',
                fill: true, tension: 0.4, borderWidth: 2, pointRadius: 2,
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'top', labels: { font: { size: 11 } } } },
        scales: {
            x: { grid: { display: false }, ticks: { font: { size: 10 }, maxTicksLimit: 10 } },
            y: { beginAtZero: true, ticks: { font: { size: 10 } } }
        }
    }
});

// Invoice Doughnut
new Chart(document.getElementById('invoiceChart'), {
    type: 'doughnut',
    data: {
        labels: ['Draft', 'Diterbitkan', 'Disetujui'],
        datasets: [{
            data: [{{ $invoiceDraft }}, {{ $invoicePending }}, {{ $invoiceDisetujui }}],
            backgroundColor: ['#94a3b8', '#3b82f6', '#16a34a'],
            borderWidth: 0, hoverOffset: 6
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, cutout: '65%',
        plugins: { legend: { position: 'bottom', labels: { font: { size: 10 }, padding: 10 } } }
    }
});

// Top 5 Bar
new Chart(document.getElementById('top5Chart'), {
    type: 'bar',
    data: {
        labels: top5.map(d => d.barang ? d.barang.NamaBarang.substring(0, 18) + (d.barang.NamaBarang.length > 18 ? '…' : '') : '-'),
        datasets: [{
            label: 'Total Keluar',
            data: top5.map(d => d.total_keluar),
            backgroundColor: ['#2563a8','#1d4ed8','#3b82f6','#60a5fa','#93c5fd'],
            borderRadius: 6,
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false, indexAxis: 'y',
        plugins: { legend: { display: false } },
        scales: {
            x: { beginAtZero: true, ticks: { font: { size: 10 } } },
            y: { ticks: { font: { size: 10 } } }
        }
    }
});

// Karyawan Pie
new Chart(document.getElementById('karyawanChart'), {
    type: 'pie',
    data: {
        labels: distribusi.map(d => d.karyawan ? d.karyawan.NamaKaryawan : d.NoKaryawan),
        datasets: [{
            data: distribusi.map(d => d.total),
            backgroundColor: ['#2563a8','#16a34a','#d97706','#9333ea','#0d9488','#dc2626','#475569'],
            borderWidth: 2, borderColor: '#fff'
        }]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { position: 'bottom', labels: { font: { size: 10 }, padding: 8 } }
        }
    }
});
</script>
@endpush

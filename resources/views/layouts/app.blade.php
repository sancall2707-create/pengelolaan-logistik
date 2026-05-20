<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') – Logistik PT Bumi Karsa</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #7f1d1d;
            --primary-light: #c1272d;
            --primary-hover: #9b1c1c;
            --accent: #f59e0b;
            --sidebar-w: 260px;
            --topbar-h: 64px;
            --text-dark: #1e293b;
            --text-mid: #475569;
            --text-light: #94a3b8;
            --bg: #f1f5f9;
            --bg-card: #ffffff;
            --border: #e2e8f0;
            --success: #16a34a;
            --danger: #dc2626;
            --warning: #d97706;
            --info: #0891b2;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: var(--bg); color: var(--text-dark); display: flex; min-height: 100vh; }

        /* SIDEBAR */
        .sidebar {
            width: var(--sidebar-w); background: var(--primary);
            position: fixed; top: 0; left: 0; bottom: 0; z-index: 100;
            display: flex; flex-direction: column; overflow-y: auto;
            transition: transform 0.3s;
        }
        .sidebar-brand {
            padding: 1.25rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.1);
            display: flex; align-items: center; gap: 12px; text-decoration: none;
        }
        .brand-logo {
            width: 40px; height: 40px; background: rgba(255,255,255,0.15);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; overflow: hidden;
        }
        .brand-info .name { color: #fff; font-size: 0.9rem; font-weight: 700; line-height: 1.2; }
        .brand-info .sub { color: rgba(255,255,255,0.5); font-size: 0.68rem; }

        .sidebar-user {
            padding: 1rem 1.5rem; border-bottom: 1px solid rgba(255,255,255,0.08);
            display: flex; align-items: center; gap: 10px;
        }
        .user-avatar {
            width: 36px; height: 36px; border-radius: 50%; flex-shrink: 0;
            background: rgba(255,255,255,0.15); display: flex; align-items: center; justify-content: center;
            color: #fff; font-weight: 700; font-size: 0.9rem; border: 1.5px solid rgba(255,255,255,0.25);
        }
        .user-info .uname { color: #fff; font-size: 0.85rem; font-weight: 600; }
        .user-info .urole {
            font-size: 0.7rem; font-weight: 600; padding: 1px 8px; border-radius: 50px;
            display: inline-block; margin-top: 2px;
        }
        .urole.admin { background: rgba(22,163,74,0.2); color: #4ade80; }
        .urole.manager { background: rgba(245,158,11,0.2); color: var(--accent); }

        .sidebar-nav { padding: 1rem 0; flex: 1; }
        .nav-section-label {
            padding: 0.5rem 1.5rem 0.25rem; font-size: 0.65rem; font-weight: 700;
            text-transform: uppercase; letter-spacing: 1.5px; color: rgba(255,255,255,0.35);
        }
        .nav-item { }
        .nav-link {
            display: flex; align-items: center; gap: 10px;
            padding: 0.7rem 1.5rem; color: rgba(255,255,255,0.7);
            text-decoration: none; font-size: 0.875rem; font-weight: 500;
            transition: all 0.2s; border-left: 3px solid transparent;
        }
        .nav-link:hover { background: rgba(255,255,255,0.07); color: #fff; }
        .nav-link.active { background: rgba(255,255,255,0.12); color: #fff; border-left-color: var(--accent); }
        .nav-link i { width: 18px; text-align: center; flex-shrink: 0; }
        .nav-link .badge-pill {
            margin-left: auto; background: var(--danger); color: white;
            font-size: 0.65rem; padding: 2px 7px; border-radius: 50px; font-weight: 600;
        }

        .sidebar-footer {
            padding: 1rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.1);
        }
        .btn-logout {
            width: 100%; display: flex; align-items: center; gap: 10px;
            padding: 0.6rem 1rem; background: rgba(220,38,38,0.15); color: #f87171;
            border: 1px solid rgba(220,38,38,0.3); border-radius: 8px;
            font-size: 0.85rem; font-weight: 600; cursor: pointer; text-decoration: none;
            transition: all 0.2s;
        }
        .btn-logout:hover { background: rgba(220,38,38,0.25); }

        /* TOPBAR */
        .topbar {
            position: fixed; top: 0; left: var(--sidebar-w); right: 0; height: var(--topbar-h);
            background: var(--bg-card); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 1.5rem; z-index: 99; gap: 1rem;
        }
        .topbar-left { display: flex; align-items: center; gap: 1rem; }
        .topbar-title { font-size: 1.1rem; font-weight: 700; color: var(--text-dark); }
        .topbar-breadcrumb { font-size: 0.8rem; color: var(--text-light); }
        .topbar-right { display: flex; align-items: center; gap: 1rem; }
        .topbar-date { font-size: 0.8rem; color: var(--text-mid); }
        .btn-sidebar-toggle {
            display: none; background: none; border: none; cursor: pointer;
            font-size: 1.2rem; color: var(--text-mid); padding: 0.3rem;
        }

        /* MAIN */
        .main-wrapper { margin-left: var(--sidebar-w); margin-top: var(--topbar-h); padding: 1.5rem; min-height: calc(100vh - var(--topbar-h)); flex: 1; }

        /* ALERTS */
        .alert { padding: 0.85rem 1.25rem; border-radius: 10px; margin-bottom: 1.25rem; display: flex; align-items: flex-start; gap: 10px; font-size: 0.9rem; }
        .alert-success { background: #f0fdf4; border: 1px solid #bbf7d0; color: #15803d; }
        .alert-danger { background: #fef2f2; border: 1px solid #fecaca; color: #b91c1c; }
        .alert-warning { background: #fffbeb; border: 1px solid #fde68a; color: #92400e; }
        .alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1d4ed8; }
        .alert-close { margin-left: auto; background: none; border: none; cursor: pointer; font-size: 1.1rem; opacity: 0.6; line-height: 1; }
        .alert-close:hover { opacity: 1; }

        /* CARDS */
        .card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; overflow: hidden; }
        .card-header { padding: 1.1rem 1.5rem; border-bottom: 1px solid var(--border); display: flex; align-items: center; justify-content: space-between; }
        .card-header h5 { font-size: 0.95rem; font-weight: 700; color: var(--text-dark); display: flex; align-items: center; gap: 8px; }
        .card-header h5 i { color: var(--primary-light); }
        .card-body { padding: 1.5rem; }

        /* BUTTONS */
        .btn { display: inline-flex; align-items: center; gap: 6px; padding: 0.5rem 1.1rem; border-radius: 8px; font-size: 0.875rem; font-weight: 600; cursor: pointer; text-decoration: none; border: none; transition: all 0.2s; white-space: nowrap; }
        .btn-primary { background: var(--primary-light); color: white; }
        .btn-primary:hover { background: var(--primary); transform: translateY(-1px); }
        .btn-success { background: var(--success); color: white; }
        .btn-success:hover { background: #15803d; }
        .btn-danger { background: var(--danger); color: white; }
        .btn-danger:hover { background: #b91c1c; }
        .btn-warning { background: var(--warning); color: white; }
        .btn-warning:hover { background: #b45309; }
        .btn-outline { background: transparent; border: 1.5px solid var(--border); color: var(--text-mid); }
        .btn-outline:hover { background: var(--bg); border-color: var(--primary-light); color: var(--primary-light); }
        .btn-sm { padding: 0.3rem 0.75rem; font-size: 0.8rem; }
        .btn-icon { padding: 0.4rem 0.6rem; }

        /* TABLE */
        .table-responsive { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; font-size: 0.875rem; }
        thead th { background: #f8fafc; padding: 0.75rem 1rem; text-align: left; font-weight: 600; font-size: 0.8rem; color: var(--text-mid); border-bottom: 2px solid var(--border); white-space: nowrap; }
        tbody td { padding: 0.85rem 1rem; border-bottom: 1px solid var(--border); vertical-align: middle; }
        tbody tr:hover { background: #fafbfc; }
        tbody tr:last-child td { border-bottom: none; }

        /* BADGES */
        .badge { padding: 0.3rem 0.75rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600; white-space: nowrap; }
        .badge-success { background: #dcfce7; color: #15803d; }
        .badge-danger { background: #fee2e2; color: #b91c1c; }
        .badge-warning { background: #fef9c3; color: #a16207; }
        .badge-info { background: #dbeafe; color: #1d4ed8; }
        .badge-secondary { background: #f1f5f9; color: #475569; }
        .badge-primary { background: #eff6ff; color: #1d4ed8; }

        /* FORM */
        .form-group { margin-bottom: 1.1rem; }
        .form-label { display: block; font-size: 0.85rem; font-weight: 600; color: var(--text-dark); margin-bottom: 0.45rem; }
        .form-label span.req { color: var(--danger); }
        .form-control { width: 100%; padding: 0.6rem 0.9rem; border: 1.5px solid var(--border); border-radius: 8px; font-size: 0.875rem; font-family: inherit; color: var(--text-dark); background: white; transition: border-color 0.2s; }
        .form-control:focus { outline: none; border-color: var(--primary-light); box-shadow: 0 0 0 3px rgba(193,39,45,0.1); }
        .form-control.is-invalid { border-color: var(--danger); }
        .invalid-feedback { color: var(--danger); font-size: 0.8rem; margin-top: 0.35rem; }
        .form-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' fill='%2394a3b8' viewBox='0 0 16 16'%3E%3Cpath d='M7.247 11.14L2.451 5.658C1.885 5.013 2.345 4 3.204 4h9.592a1 1 0 0 1 .753 1.659l-4.796 5.48a1 1 0 0 1-1.506 0z'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 0.75rem center; padding-right: 2.5rem; }

        /* KPI CARDS */
        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.25rem; margin-bottom: 1.5rem; }
        .kpi-card { background: var(--bg-card); border: 1px solid var(--border); border-radius: 14px; padding: 1.25rem 1.5rem; display: flex; align-items: center; gap: 1rem; }
        .kpi-icon { width: 52px; height: 52px; border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; flex-shrink: 0; }
        .kpi-body .kpi-val { font-size: 1.7rem; font-weight: 800; color: var(--text-dark); line-height: 1; }
        .kpi-body .kpi-label { font-size: 0.8rem; color: var(--text-mid); margin-top: 4px; }
        .kpi-body .kpi-sub { font-size: 0.75rem; color: var(--text-light); margin-top: 2px; }

        /* PAGINATION */
        .pagination { display: flex; gap: 4px; align-items: center; }
        .pagination a, .pagination span { padding: 0.4rem 0.75rem; border: 1px solid var(--border); border-radius: 6px; font-size: 0.8rem; text-decoration: none; color: var(--text-mid); }
        .pagination a:hover { background: var(--bg); border-color: var(--primary-light); color: var(--primary-light); }
        .pagination .active { background: var(--primary-light); color: white; border-color: var(--primary-light); }

        /* OVERLAY */
        .sidebar-overlay { display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.4); z-index: 99; }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
        }
        @media (max-width: 768px) {
            .sidebar { transform: translateX(-100%); }
            .sidebar.open { transform: translateX(0); }
            .sidebar-overlay.show { display: block; }
            .topbar { left: 0; }
            .main-wrapper { margin-left: 0; padding: 1rem; }
            .btn-sidebar-toggle { display: flex; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .topbar-date { display: none; }
        }
        @media (max-width: 480px) {
            .kpi-grid { grid-template-columns: 1fr; }
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Sidebar Overlay (mobile) -->
<div class="sidebar-overlay" id="sidebarOverlay" onclick="closeSidebar()"></div>

<!-- SIDEBAR -->
<aside class="sidebar" id="sidebar">
    <a href="{{ route('home') }}" class="sidebar-brand">
        <div class="brand-logo">
            <img src="/images/logo-bumi-karya.png" alt="PT Bumi Karsa" style="width:30px; height:30px; object-fit:contain;">
        </div>
        <div class="brand-info">
            <div class="name">PT Bumi Karsa</div>
            <div class="sub">Sistem Logistik Proyek</div>
        </div>
    </a>

    <div class="sidebar-user">
        <div class="user-avatar">{{ strtoupper(substr(auth()->user()->NamaPengguna, 0, 1)) }}</div>
        <div class="user-info">
            <div class="uname">{{ auth()->user()->NamaPengguna }}</div>
            <span class="urole {{ auth()->user()->Role }}">{{ ucfirst(auth()->user()->Role) }}</span>
        </div>
    </div>

    <nav class="sidebar-nav">
        <div class="nav-section-label">Utama</div>
        <div class="nav-item">
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="fas fa-gauge-high"></i> Dashboard
            </a>
        </div>

        @if(auth()->user()->Role === 'admin')
        <div class="nav-section-label">Master Data</div>
        <div class="nav-item">
            <a href="{{ route('karyawan.index') }}" class="nav-link {{ request()->routeIs('karyawan.*') ? 'active' : '' }}">
                <i class="fas fa-users"></i> Data Karyawan
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('barang.index') }}" class="nav-link {{ request()->routeIs('barang.*') ? 'active' : '' }}">
                <i class="fas fa-boxes-stacking"></i> Data Barang
            </a>
        </div>

        <div class="nav-section-label">Transaksi</div>
        <div class="nav-item">
            <a href="{{ route('stok-masuk.index') }}" class="nav-link {{ request()->routeIs('stok-masuk.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-down-to-bracket"></i> Stok Masuk
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('stok-keluar.index') }}" class="nav-link {{ request()->routeIs('stok-keluar.*') ? 'active' : '' }}">
                <i class="fas fa-arrow-up-from-bracket"></i> Stok Keluar
            </a>
        </div>
        @endif

        <div class="nav-section-label">Invoice & Laporan</div>
        <div class="nav-item">
            <a href="{{ route('invoice.index') }}" class="nav-link {{ request()->routeIs('invoice.*') ? 'active' : '' }}">
                <i class="fas fa-file-invoice"></i> Invoice
                @php $pending = \App\Models\Invoice::where('StatusInvoice','Diterbitkan')->count(); @endphp
                @if($pending > 0)
                    <span class="badge-pill">{{ $pending }}</span>
                @endif
            </a>
        </div>
        <div class="nav-item">
            <a href="{{ route('laporan.index') }}" class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}">
                <i class="fas fa-file-chart-column"></i> Laporan
            </a>
        </div>
    </nav>

    <div class="sidebar-footer">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn-logout">
                <i class="fas fa-right-from-bracket"></i> Keluar
            </button>
        </form>
    </div>
</aside>

<!-- TOPBAR -->
<header class="topbar">
    <div class="topbar-left">
        <button class="btn-sidebar-toggle" onclick="toggleSidebar()">
            <i class="fas fa-bars"></i>
        </button>
        <div>
            <div class="topbar-title">@yield('title', 'Dashboard')</div>
            <div class="topbar-breadcrumb">@yield('breadcrumb', 'Beranda / Dashboard')</div>
        </div>
    </div>
    <div class="topbar-right">
        <div class="topbar-date" id="topbarDate"></div>
    </div>
</header>

<!-- MAIN CONTENT -->
<main class="main-wrapper">
    @if(session('success'))
        <div class="alert alert-success" id="flashAlert">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger" id="flashAlert">
            <i class="fas fa-circle-exclamation"></i>
            <span>{{ session('error') }}</span>
            <button class="alert-close" onclick="this.parentElement.remove()">&times;</button>
        </div>
    @endif

    @yield('content')
</main>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebarOverlay').classList.toggle('show');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebarOverlay').classList.remove('show');
}
// Live date/time
function updateTime() {
    const now = new Date();
    const opts = { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' };
    document.getElementById('topbarDate').textContent = now.toLocaleDateString('id-ID', opts);
}
updateTime();

// Auto-dismiss flash after 5s
setTimeout(() => {
    const el = document.getElementById('flashAlert');
    if (el) el.remove();
}, 5000);
</script>
@stack('scripts')
</body>
</html>

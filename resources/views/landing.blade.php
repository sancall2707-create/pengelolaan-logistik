<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PT Bumi Karsa – Sistem Pengelolaan Logistik</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        :root {
            --primary: #7f1d1d;
            --primary-light: #c1272d;
            --accent: #f59e0b;
            --accent-dark: #d97706;
            --text-dark: #1e293b;
            --text-mid: #475569;
            --text-light: #94a3b8;
            --bg-light: #f8fafc;
            --border: #e2e8f0;
            --white: #ffffff;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; color: var(--text-dark); background: var(--white); }

        /* NAVBAR */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 1000;
            background: rgba(127, 29, 29, 0.97);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255,255,255,0.1);
            padding: 0 2rem;
            display: flex; align-items: center; justify-content: space-between;
            height: 70px;
        }
        .navbar-brand { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .navbar-brand .logo-icon {
            width: 42px; height: 42px; background: rgba(255,255,255,0.15);
            border-radius: 10px; display: flex; align-items: center; justify-content: center;
            flex-shrink: 0;
        }
        .navbar-brand .brand-text { color: var(--white); }
        .navbar-brand .brand-text .company { font-size: 1rem; font-weight: 700; line-height: 1.1; }
        .navbar-brand .brand-text .tagline { font-size: 0.7rem; color: rgba(255,255,255,0.6); font-weight: 400; }
        .navbar-nav { display: flex; align-items: center; gap: 1.5rem; list-style: none; }
        .navbar-nav a { color: rgba(255,255,255,0.8); text-decoration: none; font-size: 0.9rem; font-weight: 500; transition: color 0.2s; }
        .navbar-nav a:hover { color: var(--accent); }
        .btn-nav-login {
            background: var(--accent); color: var(--primary) !important;
            padding: 0.5rem 1.4rem; border-radius: 8px; font-weight: 600 !important;
            transition: all 0.2s !important;
        }
        .btn-nav-login:hover { background: var(--accent-dark) !important; transform: translateY(-1px); }
        .hamburger { display: none; color: white; font-size: 1.4rem; background: none; border: none; cursor: pointer; }

        /* HERO */
        .hero {
            min-height: 100vh;
            background-color: #3b0a0a;
            background-image:
                url('/images/hero-bg.jpg'),
                repeating-linear-gradient(0deg, rgba(255,255,255,0.025) 0px, rgba(255,255,255,0.025) 1px, transparent 1px, transparent 60px),
                repeating-linear-gradient(90deg, rgba(255,255,255,0.025) 0px, rgba(255,255,255,0.025) 1px, transparent 1px, transparent 60px),
                linear-gradient(135deg, #3b0a0a 0%, #7f1d1d 45%, #9b1c1c 70%, #c1272d 100%);
            background-size: cover, auto, auto, cover;
            background-position: center, 0 0, 0 0, center;
            background-repeat: no-repeat, repeat, repeat, no-repeat;
            display: flex; align-items: center;
            position: relative; overflow: hidden; padding-top: 70px;
        }
        .hero-overlay {
            position: absolute; inset: 0; z-index: 1;
            background: linear-gradient(
                135deg,
                rgba(20, 3, 3, 0.93) 0%,
                rgba(90, 15, 15, 0.88) 35%,
                rgba(140, 25, 25, 0.80) 65%,
                rgba(193, 39, 45, 0.72) 100%
            );
        }
        /* Parallax shimmer overlay */
        .hero::before {
            content: ''; position: absolute; inset: 0; z-index: 2;
            background: linear-gradient(
                0deg,
                rgba(0,0,0,0.5) 0%,
                transparent 40%,
                transparent 70%,
                rgba(0,0,0,0.2) 100%
            );
        }
        /* Animated floating geometric shapes */
        .hero-float {
            position: absolute; border-radius: 50%;
            border: 1px solid rgba(255,255,255,0.06);
        }
        .hero-float-1 {
            width: 300px; height: 300px;
            top: 10%; right: 5%; z-index: 2;
            animation: floatA 10s ease-in-out infinite;
            background: radial-gradient(circle, rgba(193,39,45,0.08) 0%, transparent 70%);
        }
        .hero-float-2 {
            width: 200px; height: 200px;
            bottom: 15%; right: 20%; z-index: 2;
            animation: floatB 13s ease-in-out infinite;
            border-color: rgba(245,158,11,0.08);
            background: radial-gradient(circle, rgba(245,158,11,0.06) 0%, transparent 70%);
        }
        .hero-float-3 {
            width: 120px; height: 120px;
            top: 30%; left: 3%; z-index: 2;
            animation: floatA 8s 2s ease-in-out infinite;
            border-radius: 30% 70% 70% 30% / 30% 30% 70% 70%;
            background: rgba(255,255,255,0.03);
        }
        .hero-float-4 {
            width: 60px; height: 60px;
            top: 60%; right: 35%; z-index: 2;
            animation: floatB 6s 1s ease-in-out infinite;
            border-color: rgba(255,255,255,0.1);
            background: rgba(193,39,45,0.1);
        }
        @keyframes floatA {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            33% { transform: translateY(-20px) rotate(5deg); }
            66% { transform: translateY(10px) rotate(-3deg); }
        }
        @keyframes floatB {
            0%, 100% { transform: translateY(0) rotate(0deg) scale(1); }
            50% { transform: translateY(-30px) rotate(-8deg) scale(1.05); }
        }
        /* Scanning line effect */
        .hero-scanline {
            position: absolute; left: 0; right: 0; height: 2px; z-index: 3;
            background: linear-gradient(90deg, transparent, rgba(245,158,11,0.4), transparent);
            animation: scanline 6s linear infinite;
        }
        @keyframes scanline {
            0% { top: 70px; opacity: 0; }
            5% { opacity: 1; }
            95% { opacity: 1; }
            100% { top: 100%; opacity: 0; }
        }
        /* Hero content animations */
        @keyframes slideUpFade {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.92); }
            to { opacity: 1; transform: scale(1); }
        }
        .hero-badge { animation: slideUpFade 0.7s 0.2s ease both; }
        .hero-title  { animation: slideUpFade 0.8s 0.35s ease both; }
        .hero-desc   { animation: slideUpFade 0.7s 0.5s ease both; }
        .hero-actions { animation: slideUpFade 0.7s 0.65s ease both; }
        .hero-stats  { animation: slideUpFade 0.7s 0.8s ease both; }
        .hero-visual { animation: fadeInScale 1s 0.4s ease both; }
        /* Glowing accent line under title */
        .hero-title-line {
            display: block; width: 80px; height: 4px;
            background: linear-gradient(90deg, var(--accent), #ef4444);
            border-radius: 2px; margin: 1rem 0;
            animation: slideUpFade 0.7s 0.45s ease both;
        }
        /* Stat counter glow */
        .hero-stat .num {
            text-shadow: 0 0 30px rgba(245,158,11,0.5);
        }
        /* Card glass effect enhanced */
        .hero-card {
            backdrop-filter: blur(20px) saturate(1.5);
            box-shadow: 0 8px 40px rgba(0,0,0,0.4), inset 0 1px 0 rgba(255,255,255,0.1);
        }
        .hero-card.main { animation: fadeInScale 0.9s 0.6s ease both; }
        .hero-decor { display: none; }
        .hero-container {
            max-width: 1200px; margin: 0 auto; padding: 5rem 2rem;
            display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center;
            position: relative; z-index: 1;
        }
        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(245,158,11,0.15); border: 1px solid rgba(245,158,11,0.3);
            color: var(--accent); padding: 0.4rem 1rem; border-radius: 50px;
            font-size: 0.8rem; font-weight: 600; margin-bottom: 1.5rem;
        }
        .hero-title {
            font-size: 3.2rem; font-weight: 800; color: var(--white); line-height: 1.15;
            margin-bottom: 1.5rem;
        }
        .hero-title span { color: var(--accent); }
        .hero-desc {
            color: rgba(255,255,255,0.75); font-size: 1.1rem; line-height: 1.8;
            margin-bottom: 2.5rem;
        }
        .hero-actions { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn-hero-primary {
            background: var(--accent); color: var(--primary); padding: 0.9rem 2rem;
            border-radius: 10px; font-weight: 700; font-size: 1rem; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            transition: all 0.3s; box-shadow: 0 4px 20px rgba(245,158,11,0.3);
        }
        .btn-hero-primary:hover { background: var(--accent-dark); transform: translateY(-2px); box-shadow: 0 8px 30px rgba(245,158,11,0.4); }
        .btn-hero-secondary {
            background: rgba(255,255,255,0.1); color: var(--white); padding: 0.9rem 2rem;
            border-radius: 10px; font-weight: 600; font-size: 1rem; text-decoration: none;
            display: inline-flex; align-items: center; gap: 8px;
            border: 1px solid rgba(255,255,255,0.25); transition: all 0.3s;
        }
        .btn-hero-secondary:hover { background: rgba(255,255,255,0.2); transform: translateY(-2px); }
        .hero-stats {
            display: flex; gap: 2rem; margin-top: 3rem; flex-wrap: wrap;
        }
        .hero-stat { }
        .hero-stat .num { font-size: 2rem; font-weight: 800; color: var(--accent); line-height: 1; }
        .hero-stat .lbl { font-size: 0.8rem; color: rgba(255,255,255,0.6); margin-top: 4px; }

        /* HERO CARD VISUAL */
        .hero-visual { display: flex; justify-content: center; align-items: center; }
        .hero-card-stack { position: relative; width: 380px; height: 400px; }
        .hero-card {
            position: absolute; background: rgba(255,255,255,0.08);
            backdrop-filter: blur(20px); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px; padding: 1.5rem;
        }
        .hero-card.main { width: 340px; left: 20px; top: 0; z-index: 3; }
        .hero-card.card2 { width: 300px; left: 50px; top: 60px; z-index: 2; background: rgba(245,158,11,0.12); }
        .hero-card.card3 { width: 260px; left: 80px; top: 120px; z-index: 1; background: rgba(255,255,255,0.05); }
        .hcard-title { color: rgba(255,255,255,0.9); font-weight: 700; font-size: 0.95rem; margin-bottom: 1rem; display: flex; align-items: center; gap: 8px; }
        .hcard-title i { color: var(--accent); }
        .hcard-row { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.6rem; }
        .hcard-label { color: rgba(255,255,255,0.6); font-size: 0.8rem; }
        .hcard-val { color: var(--white); font-weight: 600; font-size: 0.85rem; }
        .hcard-val.green { color: #4ade80; }
        .hcard-val.red { color: #f87171; }
        .hcard-val.yellow { color: var(--accent); }
        .hcard-bar-wrap { background: rgba(255,255,255,0.1); border-radius: 50px; height: 6px; margin-top: 1rem; }
        .hcard-bar { height: 6px; border-radius: 50px; background: linear-gradient(90deg, var(--accent), #ef4444); width: 65%; }

        /* SECTIONS */
        section { padding: 5rem 2rem; }
        .container { max-width: 1200px; margin: 0 auto; }
        .section-header { text-align: center; margin-bottom: 3.5rem; }
        .section-label {
            display: inline-block; color: var(--primary-light); font-weight: 600; font-size: 0.85rem;
            text-transform: uppercase; letter-spacing: 2px; margin-bottom: 0.75rem;
        }
        .section-title { font-size: 2.2rem; font-weight: 800; color: var(--text-dark); margin-bottom: 1rem; line-height: 1.25; }
        .section-desc { color: var(--text-mid); max-width: 560px; margin: 0 auto; line-height: 1.7; }

        /* ABOUT */
        .about-section { background: var(--bg-light); }
        .about-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .about-img-wrap {
            background: linear-gradient(135deg, #3b0a0a 0%, var(--primary-light) 100%);
            border-radius: 24px; padding: 3rem; color: white; position: relative; overflow: hidden;
        }
        .about-img-wrap::before {
            content: ''; position: absolute; right: -40px; bottom: -40px;
            width: 200px; height: 200px; background: rgba(255,255,255,0.05); border-radius: 50%;
        }
        .about-icon-big { font-size: 5rem; color: var(--accent); margin-bottom: 1.5rem; display: block; }
        .about-img-title { font-size: 1.6rem; font-weight: 700; margin-bottom: 0.75rem; }
        .about-img-subtitle { color: rgba(255,255,255,0.75); line-height: 1.7; font-size: 0.95rem; }
        .about-founded {
            margin-top: 2rem; display: inline-flex; align-items: center; gap: 10px;
            background: rgba(245,158,11,0.2); border: 1px solid rgba(245,158,11,0.4);
            color: var(--accent); padding: 0.5rem 1rem; border-radius: 8px; font-weight: 600; font-size: 0.85rem;
        }
        .about-content h2 { font-size: 1.9rem; font-weight: 800; color: var(--text-dark); margin-bottom: 1rem; line-height: 1.3; }
        .about-content p { color: var(--text-mid); line-height: 1.8; margin-bottom: 1.25rem; }
        .about-list { list-style: none; display: flex; flex-direction: column; gap: 0.75rem; margin-top: 1rem; }
        .about-list li { display: flex; align-items: flex-start; gap: 12px; color: var(--text-mid); }
        .about-list li i { color: var(--primary-light); margin-top: 3px; flex-shrink: 0; }

        /* FEATURES */
        .features-section { background: var(--white); }
        .features-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; }
        .feature-card {
            background: var(--white); border: 1px solid var(--border);
            border-radius: 16px; padding: 2rem;
            transition: all 0.3s; cursor: default;
        }
        .feature-card:hover { transform: translateY(-6px); box-shadow: 0 20px 50px rgba(193,39,45,0.12); border-color: var(--primary-light); }
        .feature-icon {
            width: 56px; height: 56px; border-radius: 14px;
            display: flex; align-items: center; justify-content: center;
            font-size: 1.4rem; margin-bottom: 1.25rem;
        }
        .icon-blue { background: #eff6ff; color: #2563eb; }
        .icon-green { background: #f0fdf4; color: #16a34a; }
        .icon-orange { background: #fff7ed; color: #ea580c; }
        .icon-purple { background: #faf5ff; color: #9333ea; }
        .icon-red { background: #fef2f2; color: #dc2626; }
        .icon-teal { background: #f0fdfa; color: #0d9488; }
        .feature-card h3 { font-size: 1.05rem; font-weight: 700; margin-bottom: 0.6rem; color: var(--text-dark); }
        .feature-card p { font-size: 0.88rem; color: var(--text-mid); line-height: 1.7; }

        /* PROJECTS */
        .projects-section { background: var(--primary); }
        .projects-section .section-title { color: var(--white); }
        .projects-section .section-label { color: var(--accent); }
        .projects-section .section-desc { color: rgba(255,255,255,0.65); }
        .projects-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; }
        .project-card {
            background: rgba(255,255,255,0.07); border: 1px solid rgba(255,255,255,0.12);
            border-radius: 16px; padding: 1.5rem; text-align: center; transition: all 0.3s;
        }
        .project-card:hover { background: rgba(255,255,255,0.12); transform: translateY(-4px); }
        .project-card i { font-size: 2rem; color: var(--accent); margin-bottom: 1rem; display: block; }
        .project-card h4 { color: var(--white); font-weight: 600; font-size: 0.95rem; margin-bottom: 0.4rem; }
        .project-card p { color: rgba(255,255,255,0.6); font-size: 0.8rem; }

        /* STATS COUNTER */
        .stats-section { background: var(--bg-light); }
        .stats-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 2rem; text-align: center; }
        .stat-item { }
        .stat-num { font-size: 3rem; font-weight: 800; color: var(--primary); line-height: 1; margin-bottom: 0.5rem; }
        .stat-num span { color: var(--accent); }
        .stat-label { color: var(--text-mid); font-size: 0.95rem; }

        /* CTA */
        .cta-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            text-align: center;
        }
        .cta-section h2 { font-size: 2.2rem; font-weight: 800; color: var(--white); margin-bottom: 1rem; }
        .cta-section p { color: rgba(255,255,255,0.75); margin-bottom: 2.5rem; font-size: 1.05rem; max-width: 600px; margin-left: auto; margin-right: auto; }
        .cta-actions { display: flex; justify-content: center; gap: 1rem; flex-wrap: wrap; }
        .btn-cta {
            background: var(--accent); color: var(--primary); padding: 1rem 2.5rem;
            border-radius: 10px; font-weight: 700; font-size: 1.05rem; text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
            transition: all 0.3s; box-shadow: 0 4px 20px rgba(245,158,11,0.3);
        }
        .btn-cta:hover { background: var(--accent-dark); transform: translateY(-2px); }
        .btn-cta-outline {
            background: transparent; color: var(--white); padding: 1rem 2.5rem;
            border-radius: 10px; font-weight: 600; font-size: 1.05rem; text-decoration: none;
            display: inline-flex; align-items: center; gap: 10px;
            border: 2px solid rgba(255,255,255,0.4); transition: all 0.3s;
        }
        .btn-cta-outline:hover { background: rgba(255,255,255,0.1); transform: translateY(-2px); }

        /* FOOTER */
        footer {
            background: #0a1628; color: rgba(255,255,255,0.65); text-align: center;
            padding: 2rem;
        }
        footer .footer-brand { font-size: 1rem; font-weight: 700; color: var(--white); margin-bottom: 0.5rem; }
        footer p { font-size: 0.85rem; }
        footer .footer-links { display: flex; justify-content: center; gap: 2rem; margin: 1rem 0; }
        footer .footer-links a { color: rgba(255,255,255,0.5); text-decoration: none; font-size: 0.85rem; transition: color 0.2s; }
        footer .footer-links a:hover { color: var(--accent); }

        /* MOBILE */
        @media (max-width: 768px) {
            .navbar-nav { display: none; flex-direction: column; position: absolute; top: 70px; left: 0; right: 0; background: #7f1d1d; padding: 1rem 2rem; gap: 1rem; }
            .navbar-nav.open { display: flex; }
            .hamburger { display: block; }
            .hero-container { grid-template-columns: 1fr; text-align: center; }
            .hero-visual { display: none; }
            .hero-title { font-size: 2.2rem; }
            .hero-actions { justify-content: center; }
            .hero-stats { justify-content: center; }
            .about-grid { grid-template-columns: 1fr; }
            .features-grid { grid-template-columns: 1fr; }
            .projects-grid { grid-template-columns: repeat(2, 1fr); }
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="{{ route('home') }}" class="navbar-brand">
        <div class="logo-icon">
            <img src="/images/logo-bumi-karya.png" alt="PT Bumi Karsa" style="width:34px; height:34px; object-fit:contain;">
        </div>
        <div class="brand-text">
            <div class="company">PT Bumi Karsa</div>
            <div class="tagline">Sistem Pengelolaan Logistik</div>
        </div>
    </a>
    <button class="hamburger" onclick="toggleMenu()"><i class="fas fa-bars"></i></button>
    <ul class="navbar-nav" id="navMenu">
        <li><a href="#tentang">Tentang</a></li>
        <li><a href="#fitur">Fitur Sistem</a></li>
        <li><a href="#proyek">Proyek</a></li>
        <li><a href="#kontak">Kontak</a></li>
        <li><a href="{{ route('login') }}" class="btn-nav-login"><i class="fas fa-sign-in-alt"></i> Masuk Sistem</a></li>
    </ul>
</nav>

<!-- HERO -->
<section class="hero" id="beranda">
    <div class="hero-overlay"></div>
    <div class="hero-scanline"></div>
    <div class="hero-float hero-float-1"></div>
    <div class="hero-float hero-float-2"></div>
    <div class="hero-float hero-float-3"></div>
    <div class="hero-float hero-float-4"></div>
    <div class="hero-container">
        <div class="hero-content">
            <div class="hero-badge">
                <i class="fas fa-hard-hat"></i>
                Proyek RS Muhammad Husein Palembang
            </div>
            <h1 class="hero-title">
                Sistem Pengelolaan<br>
                <span>Logistik Proyek</span><br>
                Konstruksi
            </h1>
            <span class="hero-title-line"></span>
            <p class="hero-desc">
                Solusi digital terpadu untuk PT Bumi Karsa dalam mengelola stok material konstruksi secara real-time,
                mencatat transaksi barang masuk & keluar, serta menghasilkan laporan dan invoice otomatis.
            </p>
            <div class="hero-actions">
                <a href="{{ route('login') }}" class="btn-hero-primary">
                    <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
                </a>
                <a href="#tentang" class="btn-hero-secondary">
                    <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
                </a>
            </div>
            <div class="hero-stats">
                <div class="hero-stat">
                    <div class="num">55+</div>
                    <div class="lbl">Tahun Berpengalaman</div>
                </div>
                <div class="hero-stat">
                    <div class="num">19</div>
                    <div class="lbl">Jenis Material</div>
                </div>
                <div class="hero-stat">
                    <div class="num">4</div>
                    <div class="lbl">Kategori Logistik</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="hero-card-stack">
                <div class="hero-card main">
                    <div class="hcard-title"><i class="fas fa-boxes"></i> Ringkasan Stok</div>
                    <div class="hcard-row">
                        <span class="hcard-label">Total Material</span>
                        <span class="hcard-val">19 Jenis</span>
                    </div>
                    <div class="hcard-row">
                        <span class="hcard-label">Stok Masuk (Bulan Ini)</span>
                        <span class="hcard-val green">+1.250 unit</span>
                    </div>
                    <div class="hcard-row">
                        <span class="hcard-label">Stok Keluar (Bulan Ini)</span>
                        <span class="hcard-val red">−840 unit</span>
                    </div>
                    <div class="hcard-row">
                        <span class="hcard-label">Stok Kritis</span>
                        <span class="hcard-val yellow">2 Item</span>
                    </div>
                    <div class="hcard-bar-wrap"><div class="hcard-bar"></div></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about-section" id="tentang">
    <div class="container">
        <div class="about-grid">
            <div class="about-img-wrap">
                <i class="fas fa-building-columns about-icon-big"></i>
                <h3 class="about-img-title">PT Bumi Karsa</h3>
                <p class="about-img-subtitle">
                    Kontraktor swasta nasional terpercaya yang telah berkontribusi dalam
                    pembangunan infrastruktur Indonesia selama lebih dari lima dekade.
                </p>
                <div class="about-founded">
                    <i class="fas fa-calendar-check"></i>
                    Berdiri sejak 14 Februari 1969
                </div>
            </div>
            <div class="about-content">
                <h2>Mengenal PT Bumi Karsa (Kalla Construction)</h2>
                <p>
                    PT Bumi Karsa merupakan anak perusahaan Kalla Group yang bergerak di bidang
                    konstruksi nasional. Perusahaan ini aktif menangani berbagai proyek infrastruktur
                    skala besar di seluruh Indonesia.
                </p>
                <p>
                    Dengan pengalaman lebih dari 55 tahun, PT Bumi Karsa telah berhasil menyelesaikan
                    ratusan proyek di bidang konstruksi jalan, jembatan, irigasi, gedung perkantoran,
                    rumah sakit, dan berbagai fasilitas umum lainnya.
                </p>
                <ul class="about-list">
                    <li><i class="fas fa-check-circle"></i><span>Proyek aktif: RS Muhammad Husein Palembang</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Pengelolaan material konstruksi yang terdigitalisasi</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Tim logistik profesional dan terlatih</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Standar SNI dalam pemilihan material besi beton</span></li>
                    <li><i class="fas fa-check-circle"></i><span>Sistem pelaporan transparan dan real-time</span></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section class="features-section" id="fitur">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Fitur Unggulan</span>
            <h2 class="section-title">Semua yang Anda Butuhkan<br>dalam Satu Sistem</h2>
            <p class="section-desc">
                Sistem logistik kami dirancang khusus untuk kebutuhan proyek konstruksi
                PT Bumi Karsa dengan fitur-fitur terintegrasi.
            </p>
        </div>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon icon-blue"><i class="fas fa-chart-line"></i></div>
                <h3>Dashboard Analisis Real-Time</h3>
                <p>Pantau kondisi stok, tren penggunaan material, dan KPI logistik secara visual dengan grafik interaktif Chart.js.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon icon-green"><i class="fas fa-boxes-stacking"></i></div>
                <h3>Manajemen Stok Masuk & Keluar</h3>
                <p>Catat setiap transaksi barang masuk dan keluar dengan detail lengkap, termasuk upload bukti memo pengeluaran.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon icon-orange"><i class="fas fa-file-invoice"></i></div>
                <h3>Invoice Digital Otomatis</h3>
                <p>Sistem otomatis membuat invoice setiap transaksi keluar. Invoice dapat diterbitkan, disetujui, dan diunduh sebagai PDF.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon icon-purple"><i class="fas fa-users-gear"></i></div>
                <h3>Manajemen Karyawan</h3>
                <p>Kelola data karyawan proyek dengan mudah. Setiap transaksi stok terhubung dengan data karyawan yang bertanggung jawab.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon icon-red"><i class="fas fa-triangle-exclamation"></i></div>
                <h3>Notifikasi Stok Kritis</h3>
                <p>Sistem menampilkan peringatan otomatis ketika stok material mendekati batas minimum yang telah ditentukan.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon icon-teal"><i class="fas fa-file-pdf"></i></div>
                <h3>Laporan PDF Lengkap</h3>
                <p>Generate laporan stok masuk, keluar, dan rekap bulanan dalam format PDF siap cetak dengan satu klik.</p>
            </div>
        </div>
    </div>
</section>

<!-- PROJECTS -->
<section class="projects-section" id="proyek">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Jenis Proyek</span>
            <h2 class="section-title">Keahlian Konstruksi Nasional</h2>
            <p class="section-desc">PT Bumi Karsa berpengalaman menangani berbagai jenis proyek konstruksi di seluruh Indonesia.</p>
        </div>
        <div class="projects-grid">
            <div class="project-card">
                <i class="fas fa-road"></i>
                <h4>Jalan & Tol</h4>
                <p>Pembangunan dan pemeliharaan infrastruktur jalan nasional</p>
            </div>
            <div class="project-card">
                <i class="fas fa-bridge"></i>
                <h4>Jembatan</h4>
                <p>Konstruksi jembatan beton bertulang dan baja skala besar</p>
            </div>
            <div class="project-card">
                <i class="fas fa-hospital"></i>
                <h4>Gedung RS</h4>
                <p>Pembangunan fasilitas kesehatan RS Muhammad Husein Palembang</p>
            </div>
            <div class="project-card">
                <i class="fas fa-water"></i>
                <h4>Irigasi</h4>
                <p>Sistem irigasi dan pengelolaan sumber daya air</p>
            </div>
        </div>
    </div>
</section>

<!-- STATS -->
<section class="stats-section">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-item">
                <div class="stat-num">55<span>+</span></div>
                <div class="stat-label">Tahun Pengalaman</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">500<span>+</span></div>
                <div class="stat-label">Proyek Selesai</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">19</div>
                <div class="stat-label">Jenis Material Dikelola</div>
            </div>
            <div class="stat-item">
                <div class="stat-num">4</div>
                <div class="stat-label">Kategori Material Utama</div>
            </div>
        </div>
    </div>
</section>

<!-- CTA -->
<section class="cta-section" id="kontak">
    <div class="container">
        <h2>Siap Mengelola Logistik<br>Secara Digital?</h2>
        <p>
            Sistem pengelolaan logistik PT Bumi Karsa hadir untuk menggantikan pencatatan manual
            dengan solusi digital yang akurat, efisien, dan terstruktur.
        </p>
        <div class="cta-actions">
            <a href="{{ route('login') }}" class="btn-cta">
                <i class="fas fa-sign-in-alt"></i> Masuk ke Sistem
            </a>
            <a href="#tentang" class="btn-cta-outline">
                <i class="fas fa-info-circle"></i> Tentang Sistem
            </a>
        </div>
    </div>
</section>

<!-- FOOTER -->
<footer>
    <div class="footer-brand">PT Bumi Karsa – Sistem Pengelolaan Logistik</div>
    <div class="footer-links">
        <a href="#beranda">Beranda</a>
        <a href="#tentang">Tentang</a>
        <a href="#fitur">Fitur</a>
        <a href="#proyek">Proyek</a>
    </div>
    <p>Proyek RS Muhammad Husein Palembang &bull; Dikembangkan oleh R AM Hafidz Prayoga (22111008)</p>
    <p style="margin-top:0.4rem;">Program Studi Sistem Informasi – Universitas Siguntang Mahaputra &bull; &copy; {{ date('Y') }}</p>
</footer>

<script>
function toggleMenu() {
    document.getElementById('navMenu').classList.toggle('open');
}

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(a => {
    a.addEventListener('click', function(e) {
        const href = this.getAttribute('href');
        if (href.length > 1) {
            e.preventDefault();
            document.querySelector(href)?.scrollIntoView({ behavior: 'smooth' });
            document.getElementById('navMenu').classList.remove('open');
        }
    });
});

// Parallax on hero background
const hero = document.querySelector('.hero');
window.addEventListener('scroll', () => {
    const scrolled = window.scrollY;
    if (scrolled < window.innerHeight) {
        hero.style.backgroundPositionY = (scrolled * 0.4) + 'px';
    }
});

// Navbar shrink on scroll
const navbar = document.querySelector('.navbar');
window.addEventListener('scroll', () => {
    if (window.scrollY > 60) {
        navbar.style.height = '58px';
        navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.3)';
    } else {
        navbar.style.height = '70px';
        navbar.style.boxShadow = 'none';
    }
});

// Counter animation for stats
function animateCounter(el, target, suffix = '') {
    let start = 0;
    const duration = 1800;
    const step = timestamp => {
        if (!startTime) startTime = timestamp;
        const progress = Math.min((timestamp - startTime) / duration, 1);
        const eased = 1 - Math.pow(1 - progress, 3);
        el.textContent = Math.floor(eased * target) + suffix;
        if (progress < 1) requestAnimationFrame(step);
    };
    let startTime = null;
    requestAnimationFrame(step);
}

// Trigger counter when stats section enters view
const statsSection = document.querySelector('.stats-section');
let countersDone = false;
const statNums = document.querySelectorAll('.stat-num');
const targets = [55, 500, 19, 4];
const suffixes = ['+', '+', '', ''];

const observer = new IntersectionObserver(entries => {
    if (entries[0].isIntersecting && !countersDone) {
        countersDone = true;
        statNums.forEach((el, i) => {
            const span = el.querySelector('span');
            const suffix = span ? span.textContent : suffixes[i];
            if (span) el.textContent = '';
            animateCounter(el, targets[i], suffix);
        });
    }
}, { threshold: 0.5 });

if (statsSection) observer.observe(statsSection);

// Hero stat counter animate on load
setTimeout(() => {
    document.querySelectorAll('.hero-stat .num').forEach(el => {
        const txt = el.textContent;
        const num = parseInt(txt);
        const suf = txt.replace(/[0-9]/g, '');
        if (!isNaN(num)) {
            el.textContent = '0';
            let s = 0;
            const interval = setInterval(() => {
                s += Math.ceil(num / 25);
                if (s >= num) { s = num; clearInterval(interval); }
                el.textContent = s + suf;
            }, 40);
        }
    });
}, 900);
</script>
</body>
</html>

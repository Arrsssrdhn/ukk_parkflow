<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ParkFlow</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        /* ─── LIGHT THEME ─────────────────────────────── */
        :root {
            --bg: #f0f2f5;
            --sidebar-bg: #ffffff;
            --topbar-bg: #ffffff;
            --card-bg: #ffffff;
            --border: #e8eaed;
            --text: #1a1a2e;
            --subtext: #888;
            --menu-hover: #eef2ff;
            --menu-active-text: #3b5bdb;
            --table-head-bg: #fafbfc;
            --table-row-border: #f8f9fa;
            --input-bg: #ffffff;
            --input-border: #dee2e6;
        }

        /* ─── DARK THEME ──────────────────────────────── */
        [data-theme="dark"] {
            --bg: #080b14;
            --sidebar-bg: rgba(15, 18, 30, 0.85);
            --topbar-bg: rgba(15, 18, 30, 0.85);
            --card-bg: rgba(20, 24, 40, 0.75);
            --border: rgba(100, 120, 255, 0.12);
            --text: #e8eaed;
            --subtext: #7a8099;
            --menu-hover: rgba(100, 120, 255, 0.1);
            --menu-active-text: #7c9dff;
            --table-head-bg: rgba(15, 18, 30, 0.6);
            --table-row-border: rgba(100, 120, 255, 0.06);
            --input-bg: rgba(20, 24, 40, 0.8);
            --input-border: rgba(100, 120, 255, 0.2);
        }

        * { box-sizing: border-box; }
        body {
            background: var(--bg);
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            transition: background 0.4s;
            overflow-x: hidden;
        }

        /* ─── DARK BG AMBIENT ORBS ────────────────────── */
        [data-theme="dark"] body::before,
        [data-theme="dark"] body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
            animation: floatOrb 8s ease-in-out infinite alternate;
        }
        [data-theme="dark"] body::before {
            width: 500px; height: 500px;
            background: radial-gradient(circle, rgba(59, 91, 219, 0.18) 0%, transparent 70%);
            top: -100px; left: 100px;
        }
        [data-theme="dark"] body::after {
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(124, 58, 237, 0.14) 0%, transparent 70%);
            bottom: 0; right: 200px;
            animation-delay: -4s;
        }
        @keyframes floatOrb {
            0%   { transform: translate(0, 0) scale(1); }
            100% { transform: translate(30px, 20px) scale(1.08); }
        }

        /* ─── ANIMATED GLOW BORDER KEYFRAMES ─────────── */
        @keyframes rotateBorder {
            0%   { --angle: 0deg; }
            100% { --angle: 360deg; }
        }
        @property --angle {
            syntax: '<angle>';
            initial-value: 0deg;
            inherits: false;
        }
        @keyframes glowPulse {
            0%, 100% { opacity: 0.5; }
            50%       { opacity: 1; }
        }

        /* ─── LIQUID GLASS MIXIN (dark only) ─────────── */
        [data-theme="dark"] .sidebar,
        [data-theme="dark"] .topbar,
        [data-theme="dark"] .card-box,
        [data-theme="dark"] .stat-card {
            background: rgba(12, 15, 28, 0.72) !important;
            backdrop-filter: blur(24px) saturate(180%);
            -webkit-backdrop-filter: blur(24px) saturate(180%);
            box-shadow:
                0 8px 32px rgba(0, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.06),
                inset 0 -1px 0 rgba(0, 0, 0, 0.3);
        }

        /* Animated rotating glow border on cards */
        [data-theme="dark"] .card-box,
        [data-theme="dark"] .stat-card {
            position: relative;
            border: 1px solid transparent !important;
            border-radius: 12px;
        }
        [data-theme="dark"] .card-box::before,
        [data-theme="dark"] .stat-card::before {
            content: '';
            position: absolute;
            inset: -1px;
            border-radius: 13px;
            padding: 1px;
            background: conic-gradient(
                from var(--angle),
                rgba(59, 91, 219, 0.8),
                rgba(124, 58, 237, 0.6),
                rgba(16, 185, 129, 0.5),
                rgba(245, 158, 11, 0.4),
                rgba(59, 91, 219, 0.8)
            );
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            animation: rotateBorder 4s linear infinite;
            opacity: 0.4;
            pointer-events: none;
            z-index: 0;
        }
        [data-theme="dark"] .card-box:hover::before,
        [data-theme="dark"] .stat-card:hover::before {
            opacity: 0.9;
            animation-duration: 2s;
        }

        /* Keep content above the pseudo border */
        [data-theme="dark"] .card-box > *,
        [data-theme="dark"] .stat-card > * { position: relative; z-index: 1; }

        /* Stat card colored glow on hover */
        [data-theme="dark"] .stat-card {
            transition: box-shadow 0.3s, transform 0.3s;
            overflow: visible !important;
        }
        [data-theme="dark"] .stat-card:nth-child(1) { --glow: rgba(59, 91, 219, 0.35); }
        [data-theme="dark"] .stat-card:nth-child(2) { --glow: rgba(16, 185, 129, 0.35); }
        [data-theme="dark"] .stat-card:nth-child(3) { --glow: rgba(245, 158, 11, 0.35); }
        [data-theme="dark"] .stat-card:nth-child(4) { --glow: rgba(139, 92, 246, 0.35); }
        [data-theme="dark"] .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 0 30px var(--glow, rgba(59,91,219,0.3)), 0 12px 40px rgba(0,0,0,0.5);
        }

        /* card-box overflow fix — allow glow border to show */
        [data-theme="dark"] .card-box {
            overflow: visible !important;
        }
        /* But clip the inner table content */
        [data-theme="dark"] .card-box .table-responsive,
        [data-theme="dark"] .card-box table {
            border-radius: 0 0 12px 12px;
            overflow: hidden;
        }

        /* Sidebar glow line */
        [data-theme="dark"] .sidebar {
            border-right: 1px solid rgba(100, 120, 255, 0.15) !important;
            box-shadow: 4px 0 24px rgba(59, 91, 219, 0.1);
        }

        /* Topbar glow line */
        [data-theme="dark"] .topbar {
            border-bottom: 1px solid rgba(100, 120, 255, 0.12) !important;
            box-shadow: 0 4px 20px rgba(0,0,0,0.4);
        }

        /* Active menu item glow */
        [data-theme="dark"] .sidebar-menu a.active {
            background: rgba(100, 120, 255, 0.15) !important;
            color: #7c9dff !important;
            box-shadow: inset 3px 0 0 #7c9dff, 0 0 12px rgba(124, 157, 255, 0.15);
        }

        /* Card header */
        [data-theme="dark"] .card-box .card-header-box {
            border-bottom: 1px solid rgba(255,255,255,0.05) !important;
            background: rgba(255,255,255,0.02);
            border-radius: 12px 12px 0 0;
        }

        /* Table dark background */
        [data-theme="dark"] .table thead th {
            background: rgba(8, 11, 22, 0.8) !important;
            color: rgba(124, 157, 255, 0.7) !important;
        }
        [data-theme="dark"] .table tbody td {
            background: rgba(12, 15, 28, 0.6);
        }
        [data-theme="dark"] .table tbody tr:hover td {
            background: rgba(100, 120, 255, 0.08);
        }
        [data-theme="dark"] .table tbody tr:last-child td:first-child { border-radius: 0 0 0 12px; }
        [data-theme="dark"] .table tbody tr:last-child td:last-child  { border-radius: 0 0 12px 0; }

        /* Icon wrap glow */
        [data-theme="dark"] .stat-card .icon-wrap {
            background: rgba(100, 120, 255, 0.15);
            box-shadow: 0 0 14px rgba(100, 120, 255, 0.25);
        }

        /* Ambient colored dots in background */
        [data-theme="dark"] .main-content::before {
            content: '';
            position: fixed;
            width: 300px; height: 300px;
            background: radial-gradient(circle, rgba(16, 185, 129, 0.08) 0%, transparent 70%);
            bottom: 100px; left: 300px;
            border-radius: 50%;
            filter: blur(60px);
            pointer-events: none;
            z-index: 0;
            animation: floatOrb 10s ease-in-out infinite alternate;
            animation-delay: -2s;
        }

        /* z-index fix */
        [data-theme="dark"] .sidebar,
        [data-theme="dark"] .topbar { z-index: 100; }
        [data-theme="dark"] .page-body { position: relative; z-index: 1; }

        /* ─── SHARED STYLES ───────────────────────────── */
        .sidebar {
            width: 220px; height: 100vh; position: fixed; top: 0; left: 0;
            background: var(--sidebar-bg); border-right: 1px solid var(--border);
            display: flex; flex-direction: column; z-index: 100;
            transition: all 0.4s;
        }
        .sidebar-brand { padding: 20px 20px 10px; border-bottom: 1px solid var(--border); }
        .sidebar-brand h5 { font-weight: 700; font-size: 15px; margin: 0; color: var(--text); }
        .sidebar-brand small { color: var(--subtext); font-size: 11px; }
        .sidebar-menu { padding: 16px 12px; flex: 1; }
        .sidebar-menu .menu-label { font-size: 10px; color: var(--subtext); text-transform: uppercase; letter-spacing: 1px; padding: 0 8px; margin-bottom: 6px; }
        .sidebar-menu a {
            display: flex; align-items: center; gap: 10px; padding: 9px 12px;
            color: var(--subtext); text-decoration: none; border-radius: 8px;
            font-size: 13.5px; margin-bottom: 2px; transition: all 0.2s;
        }
        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: var(--menu-hover); color: var(--menu-active-text); font-weight: 500;
        }
        .sidebar-menu a i { font-size: 15px; }

        .topbar {
            position: fixed; top: 0; left: 220px; right: 0; height: 56px;
            background: var(--topbar-bg); border-bottom: 1px solid var(--border);
            display: flex; align-items: center; justify-content: space-between;
            padding: 0 24px; z-index: 99; transition: all 0.4s;
        }
        .topbar-title { font-size: 14px; font-weight: 600; color: var(--text); display: flex; align-items: center; gap: 8px; }
        .topbar-right { display: flex; align-items: center; gap: 12px; }
        .icon-btn {
            width: 34px; height: 34px; border-radius: 50%; border: none;
            background: var(--menu-hover); display: flex; align-items: center; justify-content: center;
            cursor: pointer; color: var(--subtext); font-size: 15px; position: relative; transition: all 0.2s;
        }
        .icon-btn:hover { color: var(--menu-active-text); }
        [data-theme="dark"] .icon-btn:hover {
            box-shadow: 0 0 12px rgba(124, 157, 255, 0.3);
            color: #7c9dff;
        }
        .badge-dot { position: absolute; top: 4px; right: 4px; width: 8px; height: 8px; background: #e03131; border-radius: 50%; border: 2px solid var(--topbar-bg); }
        .topbar-user { display: flex; align-items: center; gap: 8px; cursor: pointer; }
        .topbar-user .avatar { width: 32px; height: 32px; border-radius: 50%; background: #3b5bdb; color: #fff; display: flex; align-items: center; justify-content: center; font-size: 13px; font-weight: 600; }
        [data-theme="dark"] .topbar-user .avatar { box-shadow: 0 0 12px rgba(59, 91, 219, 0.5); }
        .topbar-user .user-info small { display: block; font-size: 11px; color: var(--subtext); }
        .topbar-user .user-info span { font-size: 13px; font-weight: 600; color: var(--text); }

        .main-content { margin-left: 220px; padding-top: 56px; min-height: 100vh; }
        .page-body { padding: 28px; }
        .page-title { font-size: 22px; font-weight: 700; color: var(--text); margin-bottom: 4px; }
        .page-subtitle { font-size: 13px; color: var(--subtext); margin-bottom: 24px; }

        .stat-card { background: var(--card-bg); border-radius: 12px; padding: 20px; border: 1px solid var(--border); transition: all 0.3s; }
        .stat-card .label { font-size: 12px; color: var(--subtext); margin-bottom: 6px; }
        .stat-card .value { font-size: 26px; font-weight: 700; color: var(--text); }
        .stat-card .change { font-size: 12px; margin-top: 4px; }
        .stat-card .change.up { color: #2f9e44; }
        .stat-card .icon-wrap { width: 40px; height: 40px; border-radius: 10px; background: #eef2ff; display: flex; align-items: center; justify-content: center; color: #3b5bdb; font-size: 18px; transition: all 0.3s; }

        .card-box { background: var(--card-bg); border-radius: 12px; border: 1px solid var(--border); overflow: hidden; transition: all 0.3s; }
        .card-box .card-header-box { padding: 16px 20px; border-bottom: 1px solid var(--border); font-weight: 600; font-size: 14px; color: var(--text); }

        .table { margin: 0; }
        .table thead th { font-size: 12px; color: var(--subtext); font-weight: 500; border-bottom: 1px solid var(--border); padding: 10px 16px; background: var(--table-head-bg); }
        .table tbody td { font-size: 13.5px; padding: 12px 16px; border-bottom: 1px solid var(--table-row-border); vertical-align: middle; color: var(--text); transition: background 0.2s; }
        .table tbody tr:last-child td { border-bottom: none; }

        .form-control, .form-select {
            background: var(--input-bg); border-color: var(--input-border);
            color: var(--text); font-size: 13px; transition: all 0.2s;
        }
        .form-control:focus, .form-select:focus {
            background: var(--input-bg); color: var(--text);
            border-color: #3b5bdb; box-shadow: 0 0 0 3px rgba(59,91,219,0.15);
        }
        [data-theme="dark"] .form-control:focus,
        [data-theme="dark"] .form-select:focus {
            box-shadow: 0 0 0 3px rgba(124,157,255,0.2), 0 0 12px rgba(124,157,255,0.1);
        }

        /* ─── BADGES ──────────────────────────────────── */
        .badge-parkir  { background: #3b5bdb; color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .badge-keluar  { background: var(--table-row-border); color: var(--subtext); padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .badge-aktif   { background: #3b5bdb; color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .badge-selesai { background: var(--table-row-border); color: var(--subtext); padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .badge-admin   { background: #3b5bdb; color: #fff; padding: 3px 10px; border-radius: 20px; font-size: 11px; }
        .badge-operator{ background: var(--table-row-border); color: var(--subtext); padding: 3px 10px; border-radius: 20px; font-size: 11px; }

        [data-theme="dark"] .badge-parkir,
        [data-theme="dark"] .badge-aktif,
        [data-theme="dark"] .badge-admin {
            background: rgba(59, 91, 219, 0.3);
            color: #7c9dff;
            box-shadow: 0 0 8px rgba(59, 91, 219, 0.3);
        }
        [data-theme="dark"] .badge-keluar,
        [data-theme="dark"] .badge-selesai,
        [data-theme="dark"] .badge-operator {
            background: rgba(255,255,255,0.06);
            color: var(--subtext);
        }

        .btn-primary { background: #3b5bdb; border-color: #3b5bdb; font-size: 13px; }
        .btn-primary:hover { background: #2f4ac0; border-color: #2f4ac0; }
        [data-theme="dark"] .btn-primary {
            box-shadow: 0 0 16px rgba(59, 91, 219, 0.4);
        }
        [data-theme="dark"] .btn-primary:hover {
            box-shadow: 0 0 24px rgba(59, 91, 219, 0.6);
        }
    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="sidebar-brand">
        <h5>🚗 ParkFlow</h5>
        <small>Smart Parking</small>
    </div>
    <div class="sidebar-menu">
        <div class="menu-label">Menu</div>
        <a href="/dashboard" class="{{ request()->is('dashboard') ? 'active' : '' }}">
            <i class="bi bi-grid-1x2"></i> Dashboard
        </a>
        <a href="/transaksi" class="{{ request()->is('transaksi*') ? 'active' : '' }}">
            <i class="bi bi-arrow-left-right"></i> Transaksi
        </a>
        <a href="/kendaraan" class="{{ request()->is('kendaraan*') ? 'active' : '' }}">
            <i class="bi bi-car-front"></i> Kendaraan
        </a>
        <a href="/area" class="{{ request()->is('area*') ? 'active' : '' }}">
            <i class="bi bi-geo-alt"></i> Area Parkir
        </a>
        <a href="/tarif" class="{{ request()->is('tarif*') ? 'active' : '' }}">
            <i class="bi bi-currency-dollar"></i> Tarif
        </a>
        <a href="/laporan" class="{{ request()->is('laporan*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line"></i> Laporan
        </a>
        <a href="/admin" class="{{ request()->is('admin*') ? 'active' : '' }}">
            <i class="bi bi-gear"></i> Admin
        </a>
    </div>
</div>

<!-- Topbar -->
<div class="topbar">
    <div class="topbar-title">
        <i class="bi bi-layout-text-sidebar-reverse text-muted"></i>
        ParkFlow
    </div>
    <div class="topbar-right">
        <button class="icon-btn" onclick="toggleTheme()" id="themeBtn"><i class="bi bi-moon"></i></button>
        <button class="icon-btn">
            <i class="bi bi-bell"></i>
            <span class="badge-dot"></span>
        </button>
        <div class="topbar-user">
            <div class="avatar">A</div>
            <div class="user-info">
                <span>Arrasss</span>
                <small>Administrator</small>
            </div>
        </div>
        <a href="/logout" class="icon-btn text-decoration-none"><i class="bi bi-box-arrow-right"></i></a>
    </div>
</div>

<!-- Content -->
<div class="main-content">
    <div class="page-body">
        @yield('content')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.setAttribute('data-theme', savedTheme);
    if (savedTheme === 'dark') {
        document.getElementById('themeBtn').innerHTML = '<i class="bi bi-sun"></i>';
    }

    function toggleTheme() {
        const html = document.documentElement;
        const isDark = html.getAttribute('data-theme') === 'dark';
        const newTheme = isDark ? 'light' : 'dark';
        html.setAttribute('data-theme', newTheme);
        document.getElementById('themeBtn').innerHTML = newTheme === 'dark'
            ? '<i class="bi bi-sun"></i>'
            : '<i class="bi bi-moon"></i>';
        localStorage.setItem('theme', newTheme);
    }
</script>
</body>
</html>

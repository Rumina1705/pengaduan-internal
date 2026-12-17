<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dinas Pertanian & Ketahanan Pangan Kota Palu')</title>
    <meta name="theme-color" content="#2E7D5B">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sky-50:#F1F8E9; --sky-100:#E8F5E9; --sky-200:#C8E6C9;
            --sky-400:#A8D8B9; --sky-500:#4A9E6B; --sky-600:#2E7D5B; --sky-700:#1B5E20;
            --primary: var(--sky-500); --primary-hover: var(--sky-600);
            --bg: #F1F8E9; --surface:#FFFFFF;
            --text-dark:#0F172A; --text-muted:#64748B; --text-soft:#94A3B8;
            --border:#E8F5E9; --border-strong:#C8E6C9;
            --radius: 16px; --radius-sm:12px;
            --shadow-sm: 0 1px 2px rgba(74,158,107,.1), 0 1px 3px rgba(74,158,107,.1);
            --shadow-md: 0 4px 16px rgba(74,158,107,.12), 0 2px 6px rgba(74,158,107,.1);
            --shadow-lg: 0 16px 40px rgba(74,158,107,.18), 0 6px 16px rgba(74,158,107,.14);
            --transition: all .25s cubic-bezier(.4,0,.2,1);
        }
        * { -webkit-tap-highlight-color: transparent; }
        body {
            background-color: var(--bg);
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }
        ::selection { background: var(--sky-200); }
        ::-webkit-scrollbar { width:10px; height:10px; }
        ::-webkit-scrollbar-track { background: var(--sky-50); }
        ::-webkit-scrollbar-thumb { background: var(--sky-200); border-radius:8px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--sky-400); }

        h1,h2,h3 { font-weight: 800; letter-spacing: -0.02em; }
        a { color: var(--sky-600); text-decoration: none; transition: var(--transition); }
        a:hover { color: var(--sky-700); }

        /* ================== BUBBLE TOGGLE (GARIS 3) ================== */
        .bubble-toggle {
            position: fixed;
            top: 22px;
            left: 22px;
            width: 56px;
            height: 56px;
            flex-shrink: 0;
            background: linear-gradient(135deg, var(--sky-400) 0%, var(--sky-600) 100%);
            border: none;
            border-radius: 50%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 5px;
            cursor: pointer;
            box-shadow: 0 10px 28px rgba(74,158,107,.45), inset 0 1px 0 rgba(255,255,255,.35);
            z-index: 1200;
            transition: transform .25s cubic-bezier(.34,1.56,.64,1), box-shadow .25s ease, background .25s ease;
            -webkit-tap-highlight-color: transparent;
        }
        .bubble-toggle:hover { transform: scale(1.07) rotate(4deg); box-shadow: 0 14px 34px rgba(74,158,107,.55); }
        .bubble-toggle:active { transform: scale(.96); }
        .bubble-toggle span {
            display: block;
            width: 24px;
            height: 3px;
            background: #fff;
            border-radius: 999px;
            transition: transform .3s ease, opacity .2s ease, width .25s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,.2);
        }
        .bubble-toggle span:nth-child(2) { width: 18px; margin-right: 6px; }
        .bubble-toggle:hover span:nth-child(2) { width: 24px; margin-right: 0; }
        /* Ubah jadi X saat menu terbuka */
        .bubble-toggle.active { background: linear-gradient(135deg, #4A9E6B, #1B5E20); transform: rotate(90deg); }
        .bubble-toggle.active span:nth-child(1) { transform: translateY(8px) rotate(45deg); width: 24px; margin-right: 0; }
        .bubble-toggle.active span:nth-child(2) { opacity: 0; transform: scaleX(0); }
        .bubble-toggle.active span:nth-child(3) { transform: translateY(-8px) rotate(-45deg); width: 24px; margin-right: 0; }

        /* ================== SIDEBAR / NAVIGASI BUBBLE ================== */
        .sidebar {
            position: fixed;
            top: 92px;
            left: 22px;
            width: 288px;
            max-height: calc(100vh - 116px);
            z-index: 1100;
            background: linear-gradient(180deg, #E8F5E9 0%, #F1F8E9 100%);
            color: #E2E8F0;
            display: flex; flex-direction: column;
            padding: 26px 18px;
            border-radius: 26px;
            border: 1px solid var(--sky-200);
            box-shadow: 0 24px 60px rgba(46,125,91,.28), 0 8px 24px rgba(74,158,107,.22);
            overflow-y: auto;
            overflow-x: hidden;

            /* Disembunyikan secara default — muncul saat diklik */
            opacity: 0;
            visibility: hidden;
            transform: translateY(-14px) scale(.95);
            transform-origin: top left;
            transition: opacity .32s cubic-bezier(.22,1,.36,1), transform .38s cubic-bezier(.22,1,.36,1), visibility .32s;
            pointer-events: none;
        }
        .sidebar.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0) scale(1);
            pointer-events: auto;
        }
        .sidebar::-webkit-scrollbar { width:5px; }
        .sidebar::-webkit-scrollbar-thumb { background: var(--sky-200); border-radius: 999px; }

        .sidebar-brand { padding: 4px 8px 22px; margin-bottom: 10px; border-bottom: 1px solid var(--sky-100); }
        .brand-icon {
            width:48px; height:48px; flex-shrink:0;
            display:flex; align-items:center; justify-content:center;
            background: linear-gradient(135deg, var(--sky-400), var(--sky-600));
            border-radius: 14px; font-size:22px; color:#fff;
            box-shadow: 0 8px 20px rgba(46,125,91,.45);
        }
        .sidebar-brand h3 { font-size:17px; font-weight:800; color:var(--text-dark); margin:0 0 2px; letter-spacing:-.02em; line-height:1.25; }
        .sidebar-brand p { color: var(--sky-700); font-size:11px; margin:0; font-weight:700; letter-spacing:.08em; text-transform:uppercase; }

        .sidebar-label { padding: 12px 12px 8px; font-size:11px; font-weight:700; letter-spacing:.1em; color:var(--sky-600); text-transform:uppercase; }

        .sidebar-nav { display:flex; flex-direction:column; gap:6px; }
        .sidebar-nav a {
            display:flex; align-items:center; gap:12px;
            padding: 12px 14px; border-radius: var(--radius-sm);
            color:var(--text-muted); font-size:14px; font-weight:500;
            transition: var(--transition);
            border: 1px solid transparent;
        }
        .sidebar-nav a i { font-size:18px; width:22px; text-align:center; transition: var(--transition); }
        .sidebar-nav a:hover { background: var(--sky-100); color:var(--sky-700); transform: translateX(3px); }
        .sidebar-nav a:hover i { color: var(--sky-600); }
        .sidebar-nav a.active {
            background: linear-gradient(90deg, rgba(74,158,107,.22), rgba(168,216,185,.12));
            color:var(--sky-700); border-color: var(--sky-200);
            box-shadow: inset 3px 0 0 var(--sky-600), 0 4px 14px rgba(74,158,107,.2);
        }
        .sidebar-nav a.active i { color: var(--sky-600); }

        .sidebar-footer { margin-top:auto; padding-top:20px; border-top:1px solid var(--sky-100); }
        .sidebar-footer button,
        .btn-logout {
            width:100%; display:flex; align-items:center; gap:10px;
            background: rgba(239,68,68,.1); border:1px solid rgba(239,68,68,.24);
            color:#FCA5A5 !important; padding:12px 14px; border-radius: var(--radius-sm);
            font-size:14px; font-weight:600; transition: var(--transition); text-align:left;
        }
        .sidebar-footer button:hover, .btn-logout:hover { background:#EF4444; color:#fff !important; transform: translateY(-1px); box-shadow: 0 8px 20px rgba(239,68,68,.3); }

        /* ================== MAIN (FULL WIDTH) ================== */
        .main-content { margin-left: 0; display:flex; flex-direction:column; min-height:100vh; }

        .topbar {
            position: sticky; top:0; z-index:100;
            backdrop-filter: blur(14px); background: rgba(241,248,233,.85);
            border-bottom:1px solid var(--border);
            padding: 16px 36px 16px 96px;
            display:flex; justify-content:space-between; align-items:center; gap:16px;
        }
        .topbar-title { font-size:22px; font-weight:800; margin:0; color:var(--text-dark); letter-spacing:-.02em; }
        .topbar-subtitle { font-size:12px; color:var(--text-muted); margin:2px 0 0; }
        .topbar-user {
            display:flex; align-items:center; gap:10px;
            background:#fff; border:1px solid var(--border);
            padding: 8px 16px 8px 8px; border-radius: 999px;
            box-shadow: var(--shadow-sm); font-size:13px; color:var(--text-muted);
        }
        .topbar-user strong { color:var(--text-dark); font-weight:700; }
        .avatar-circle {
            width:32px; height:32px; border-radius:50%;
            background: linear-gradient(135deg, var(--sky-400), var(--sky-600));
            color:#fff; display:flex; align-items:center; justify-content:center;
            font-size:13px; font-weight:800; flex-shrink:0;
        }

        .content-area { padding: 36px; flex:1; max-width:1400px; width:100%; margin:0 auto; animation: fadeUp .5s ease both; }
        @keyframes fadeUp { from { opacity:0; transform: translateY(14px);} to {opacity:1; transform:none;} }

        /* ================== CARD ================== */
        .card {
            background: var(--surface); border:1px solid var(--border);
            border-radius: var(--radius); box-shadow: var(--shadow-sm);
            transition: var(--transition);
        }
        .card:hover { box-shadow: var(--shadow-md); }
        .card-title { font-size:16px; font-weight:700; letter-spacing:-.01em; }
        .stat-card { padding: 22px !important; position:relative; overflow:hidden; }
        .stat-card::after { content:''; position:absolute; left:0; top:0; bottom:0; width:4px; background: linear-gradient(180deg, var(--sky-400), var(--sky-600)); opacity:.9; }
        .stat-icon { width:46px; height:46px; display:flex; align-items:center; justify-content:center; border-radius:13px; font-size:20px; background: var(--sky-50); color: var(--sky-600); border:1px solid var(--sky-100); flex-shrink:0; }
        .stat-value { font-size:32px; font-weight:800; line-height:1; letter-spacing:-.03em; }
        .stat-label { font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase; color:var(--text-muted); }

        /* ================== TABLE ================== */
        .table-wrap { overflow:hidden; }
        .table { font-size:14px; margin:0; }
        .table thead th {
            background: var(--sky-50); color: var(--text-muted);
            font-size:11px; font-weight:700; letter-spacing:.08em; text-transform:uppercase;
            padding: 14px 20px; border-bottom:1px solid var(--border); white-space:nowrap;
        }
        .table tbody td { padding: 16px 20px; border-bottom:1px solid #F1F8E9; vertical-align:middle; }
        .table tbody tr { transition: background .2s; }
        .table tbody tr:hover { background: #F1F8E9; }
        .table tbody tr:last-child td { border-bottom:none; }

        /* ================== BADGE STATUS ================== */
        .badge-status {
            display:inline-flex; align-items:center; gap:6px;
            padding: 5px 12px; border-radius:999px;
            font-size:12px; font-weight:700; letter-spacing:.01em;
            border:1px solid transparent;
        }
        .badge-status::before { content:''; width:7px; height:7px; border-radius:50%; background: currentColor; flex-shrink:0; }
        .badge-waiting { background:#E8F5E9; color:#2E7D5B; border-color:#C8E6C9; }
        .badge-review { background:#EDE9FE; color:#7C3AED; border-color:#DDD6FE; }
        .badge-process { background:#E8F5E9; color:#2E7D5B; border-color:#C8E6C9; }
        .badge-done { background:#D1FAE5; color:#059669; border-color:#A7F3D0; }
        .badge-rejected { background:#FFE4E6; color:#E11D48; border-color:#FECDD3; }

        /* ================== BUTTONS ================== */
        .btn { border-radius:10px; font-weight:600; font-size:14px; transition: var(--transition); }
        .btn-primary { background: linear-gradient(135deg, var(--sky-500), var(--sky-600)); border:none; color:#fff; box-shadow: 0 4px 14px rgba(74,158,107,.3); }
        .btn-primary:hover, .btn-primary:focus { background: linear-gradient(135deg, var(--sky-600), var(--sky-700)); color:#fff; transform: translateY(-1px); box-shadow: 0 8px 22px rgba(74,158,107,.38); }
        .btn-outline-primary { color: var(--sky-600); border:1px solid var(--sky-400); background:#fff; }
        .btn-outline-primary:hover { background: var(--sky-500); border-color: var(--sky-500); color:#fff; transform: translateY(-1px); }
        .btn-outline-secondary { color: var(--text-muted); border:1px solid var(--border); background:#fff; }
        .btn-outline-secondary:hover { background: var(--sky-50); color: var(--text-dark); }
        .btn-outline-danger { color:#DC2626; border:1px solid #FECACA; background:#fff; }
        .btn-outline-danger:hover { background:#EF4444; border-color:#EF4444; color:#fff; }
        .btn-light { background:#fff; color: var(--sky-700); border-radius:10px; font-weight:700; }
        .btn-light:hover { background:#F1F8E9; color: var(--sky-700); transform: translateY(-1px); box-shadow: 0 6px 16px rgba(27,94,32,.18); }

        /* ================== FORM ================== */
        .form-label { font-weight:600; font-size:13px; color: var(--text-dark); margin-bottom:6px; }
        .form-control, .form-select {
            border-radius:10px; border:1px solid var(--border);
            padding: 10px 14px; font-size:14px; background:#fff; transition: var(--transition);
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--sky-500); box-shadow: 0 0 0 4px rgba(46,125,91,.12); outline:none;
        }
        .form-control::placeholder { color:#CBD5E1; }

        .alert { border-radius: var(--radius-sm); border:1px solid; font-size:14px; }
        .alert-success { background:#F0FDF4; border-color:#BBF7D0; color:#166534; }
        .alert-danger { background:#FEF2F2; border-color:#FECACA; color:#991B1B; }

        .gradient-banner {
            background: linear-gradient(120deg, #4A9E6B 0%, #A8D8B9 55%, #C8E6C9 100%);
            color:#fff; border:none; position:relative; overflow:hidden;
        }
        .gradient-banner::before, .gradient-banner::after { content:''; position:absolute; border-radius:50%; background:rgba(255,255,255,.12); }
        .gradient-banner::before { width:220px; height:220px; right:-60px; top:-80px; }
        .gradient-banner::after { width:140px; height:140px; right:120px; bottom:-80px; background:rgba(255,255,255,.08); }

        .empty-state { padding: 48px 20px; text-align:center; color: var(--text-muted); }
        .empty-state i { font-size:42px; color: var(--sky-400); display:block; margin-bottom:12px; }

        /* ================== OVERLAY & RESPONSIVE ================== */
        .sidebar-overlay {
            display:none;
            position:fixed; inset:0; z-index:1050;
            background: rgba(168,216,185,.3);
            backdrop-filter: blur(2px);
            opacity:0; transition: opacity .3s ease;
        }
        .sidebar-overlay.show { display:block; opacity:1; }

        @media (max-width: 992px) {
            .content-area { padding: 24px 16px 32px; }
            .topbar { padding: 14px 16px 14px 92px; }
            .topbar-title { font-size:18px; }
        }
        @media (max-width: 576px) {
            .bubble-toggle { top: 16px; left: 16px; width: 50px; height: 50px; }
            .bubble-toggle span { width: 20px; }
            .sidebar { top: 78px; left: 16px; width: calc(100vw - 32px); max-width: 320px; }
            .topbar { padding-left: 80px; padding-right: 14px; }
            .topbar-user .d-none-sm { display:none; }
            .stat-value { font-size:26px; }
        }
    </style>
</head>
<body>

    <!-- BUBBLE TOGGLE : GARIS 3 (HAMBURGER BULAT) -->
    @auth
        <button type="button" class="bubble-toggle" id="bubbleToggle" onclick="toggleSidebar()" aria-label="Buka menu navigasi" aria-expanded="false" title="Menu">
            <span></span>
            <span></span>
            <span></span>
        </button>
    @endauth

    <!-- NAVIGASI / SIDEBAR : MUNCUL SAAT BUBBLE DIKLIK -->
    <aside class="sidebar" id="sidebar">
        @if (auth()->check())
            @if (auth()->user()->isSuperAdmin())
                @include('partials.sidebar-superadmin')
            @elseif (auth()->user()->isAdmin())
                @include('partials.sidebar-admin')
            @else
                @include('partials.sidebar-pegawai')
            @endif
        @endif
    </aside>
    <div class="sidebar-overlay" id="sidebarOverlay"></div>

    <!-- MAIN -->
    <div class="main-content">
        <header class="topbar">
            <div>
                <h1 class="topbar-title">@yield('page-title', 'Dashboard')</h1>
                <p class="topbar-subtitle d-none d-md-block">Ringkasan aktivitas pengaduan Anda minggu ini</p>
            </div>
            @auth
                <div class="topbar-user">
                    <span class="avatar-circle">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="d-none-sm">Halo,</span> <strong>{{ auth()->user()->name }}</strong>
                </div>
            @endauth
        </header>

        <main class="content-area">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const bubbleToggle = document.getElementById('bubbleToggle');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');

        function toggleSidebar(){
            if (!sidebar) return;
            const isOpen = sidebar.classList.contains('open');
            if (isOpen) { closeSidebar(); } else { openSidebar(); }
        }

        function openSidebar(){
            sidebar.classList.add('open');
            bubbleToggle?.classList.add('active');
            bubbleToggle?.setAttribute('aria-expanded', 'true');
            bubbleToggle?.setAttribute('aria-label', 'Tutup menu navigasi');
            overlay?.classList.add('show');
        }

        function closeSidebar(){
            sidebar?.classList.remove('open');
            bubbleToggle?.classList.remove('active');
            bubbleToggle?.setAttribute('aria-expanded', 'false');
            bubbleToggle?.setAttribute('aria-label', 'Buka menu navigasi');
            overlay?.classList.remove('show');
        }

        overlay?.addEventListener('click', closeSidebar);

        // Klik di luar sidebar & bubble -> tutup
        document.addEventListener('click', function(e) {
            if (!sidebar || !sidebar.classList.contains('open')) return;
            if (sidebar.contains(e.target) || bubbleToggle?.contains(e.target)) return;
            closeSidebar();
        });

        // Tutup pakai tombol Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeSidebar();
        });

        // Tutup otomatis setelah klik link menu
        document.querySelectorAll('.sidebar-nav a').forEach(function(a) {
            a.addEventListener('click', closeSidebar);
        });
    </script>

    @auth
    <script>
        (function () {
            'use strict';

            if (window.__singleTabSecurityInitialized) return;
            window.__singleTabSecurityInitialized = true;

            var CHANNEL_NAME = 'single_tab_security_channel';
            var STORAGE_KEY = 'single_tab_security_event';
            var TAB_ID_KEY = 'active_tab_id';

            function generateTabId() {
                try {
                    if (window.crypto && typeof window.crypto.randomUUID === 'function') {
                        return window.crypto.randomUUID();
                    }
                } catch (e) {}
                return 'tab_' + Date.now().toString(36) + '_' + Math.random().toString(36).slice(2, 10);
            }

            function getOrCreateTabId() {
                try {
                    var existing = sessionStorage.getItem(TAB_ID_KEY);
                    if (existing) return existing;
                    var created = generateTabId();
                    sessionStorage.setItem(TAB_ID_KEY, created);
                    return created;
                } catch (e) {
                    // Fallback jika sessionStorage tidak tersedia: tetap buat ID lokal (tanpa persist)
                    return generateTabId();
                }
            }

            function getPageKey() {
                // Kunci berbasis path/menu saja (bukan query/hash) agar aturan "URL/menu sama" jelas.
                var path = (window.location.pathname || '/').replace(/\/+$/, '');
                return path === '' ? '/' : path;
            }

            var tabId = getOrCreateTabId();
            var currentPageKey = getPageKey();
            window.__activeTabId = tabId;
            window.__activePageKey = currentPageKey;
            window.__tabLocked = false;

            function stopPageActivity() {
                // Best-effort hentikan polling/interval yang mungkin sedang berjalan.
                try {
                    var maxIntervalId = window.setInterval(function () {}, 0);
                    for (var i = 1; i <= maxIntervalId; i++) {
                        window.clearInterval(i);
                    }
                } catch (e) {}

                try {
                    var maxTimeoutId = window.setTimeout(function () {}, 0);
                    for (var j = 1; j <= maxTimeoutId; j++) {
                        // Jangan clear timeout terakhir yang baru dibuat? tidak masalah, hanya best-effort.
                        window.clearTimeout(j);
                    }
                } catch (e2) {}
            }

            function showLockScreen() {
                if (document.getElementById('single-tab-lock-overlay')) return;

                try {
                    // Hentikan request yang masih bisa dihentikan (best-effort).
                    if (window.stop) window.stop();
                } catch (e) {}

                var overlay = document.createElement('div');
                overlay.id = 'single-tab-lock-overlay';
                overlay.setAttribute('role', 'alertdialog');
                overlay.setAttribute('aria-modal', 'true');
                overlay.style.cssText = [
                    'position:fixed',
                    'inset:0',
                    'z-index:2147483647',
                    'background:rgba(15,23,42,.96)',
                    'color:#fff',
                    'display:flex',
                    'align-items:center',
                    'justify-content:center',
                    'padding:24px',
                    'font-family:Plus Jakarta Sans,system-ui,-apple-system,sans-serif'
                ].join(';');

                var lockedLoginUrl = @json(route('login', ['from_locked' => 1]));

                overlay.innerHTML = ''
                    + '<div style="max-width:560px;width:100%;text-align:center;background:rgba(255,255,255,.06);border:1px solid rgba(255,255,255,.12);border-radius:20px;padding:36px 28px;box-shadow:0 20px 60px rgba(0,0,0,.35);backdrop-filter:blur(6px);">'
                    +   '<div style="width:72px;height:72px;margin:0 auto 18px;border-radius:50%;background:rgba(239,68,68,.16);border:1px solid rgba(239,68,68,.35);display:flex;align-items:center;justify-content:center;font-size:30px;line-height:1;">&#128274;</div>'
                    +   '<h1 style="margin:0 0 12px;font-size:28px;line-height:1.2;font-weight:800;letter-spacing:-.02em;color:#fff;">Sesi Ini Telah Ditutup</h1>'
                    +   '<p style="margin:0;font-size:15px;line-height:1.7;color:rgba(255,255,255,.86);">Halaman ini telah dipindahkan ke tab baru demi keamanan. Silakan gunakan tab yang baru.</p>'
                    +   '<p style="margin:18px 0 0;font-size:12px;line-height:1.6;color:rgba(255,255,255,.6);">Tab ini dikunci agar tidak ada dua tab aktif bersamaan.</p>'
                    +   '<a href="' + lockedLoginUrl + '" style="display:inline-flex;align-items:center;justify-content:center;gap:8px;margin-top:24px;padding:12px 22px;border-radius:12px;background:#2E7D5B;color:#fff;text-decoration:none;font-size:14px;font-weight:700;box-shadow:0 8px 20px rgba(0,0,0,.22);transition:transform .15s ease,opacity .15s ease;" onmouseover="this.style.opacity=\'.92\'" onmouseout="this.style.opacity=\'1\'">Kembali ke Login</a>'
                    + '</div>';

                try {
                    document.documentElement.style.overflow = 'hidden';
                    document.body.innerHTML = '';
                    document.body.style.margin = '0';
                    document.body.appendChild(overlay);
                } catch (e) {
                    // Fallback terakhir jika replace body gagal
                    try { document.body.appendChild(overlay); } catch (e2) {}
                }
            }

            function lockCurrentTab() {
                if (window.__tabLocked) return;
                window.__tabLocked = true;

                stopPageActivity();

                // Coba tutup tab (umumnya hanya berhasil jika tab dibuka oleh script).
                try {
                    window.close();
                } catch (e) {}

                // Jika tab tetap terbuka (window.close diblokir), tampilkan layar kunci.
                setTimeout(function () {
                    showLockScreen();
                }, 300);
            }

            function handleIncomingMessage(data) {
                if (!data || data.type !== 'TAB_OPENED') return;
                if (!data.tabId || data.tabId === tabId) return;
                // Kunci hanya jika tab lain membuka menu/URL path yang sama.
                if (!data.pageKey || data.pageKey !== currentPageKey) return;
                lockCurrentTab();
            }

            var bc = null;
            if (typeof BroadcastChannel !== 'undefined') {
                try {
                    bc = new BroadcastChannel(CHANNEL_NAME);
                    bc.onmessage = function (event) {
                        handleIncomingMessage(event.data || {});
                    };
                } catch (e) {
                    bc = null;
                }
            }

            // Fallback untuk browser tanpa BroadcastChannel / sebagai jalur tambahan.
            window.addEventListener('storage', function (event) {
                if (!event) return;
                if (event.key !== STORAGE_KEY || !event.newValue) return;
                try {
                    var payload = JSON.parse(event.newValue);
                    handleIncomingMessage(payload);
                } catch (e) {}
            });

            function broadcastTabOpened() {
                if (window.__tabLocked) return;

                var message = {
                    type: 'TAB_OPENED',
                    tabId: tabId,
                    pageKey: currentPageKey,
                    ts: Date.now()
                };

                // BroadcastChannel (utama)
                if (bc) {
                    try {
                        bc.postMessage(message);
                    } catch (e) {}
                }

                // Fallback storage event (memicu event 'storage' di tab lain saja)
                try {
                    localStorage.setItem(STORAGE_KEY, JSON.stringify({
                        type: message.type,
                        tabId: message.tabId,
                        pageKey: message.pageKey,
                        ts: message.ts,
                        nonce: Math.random().toString(36).slice(2)
                    }));
                } catch (e) {}
            }

            // Umumkan tab ini saat halaman siap. Karena tabId disimpan di sessionStorage,
            // reload pada tab yang sama akan memakai tabId yang sama (bukan false-positive).
            broadcastTabOpened();

            // Opsional: saat tab kembali terlihat, tegaskan status aktif.
            // Ini tidak mengunci tab lain kecuali tab ini memang tab aktif yang sama.
            document.addEventListener('visibilitychange', function () {
                if (!document.hidden && !window.__tabLocked) {
                    // Tidak broadcast ulang agar tidak mengunci tab lain secara agresif saat sekadar pindah fokus.
                    // Broadcast utama sudah dilakukan saat load.
                }
            });

            // Lepaskan channel saat unload (rapi, meski halaman akan ditutup/reload).
            window.addEventListener('pagehide', function () {
                if (bc) {
                    try { bc.close(); } catch (e) {}
                    bc = null;
                }
            });
        })();
    </script>
    @endauth
</body>
</html>

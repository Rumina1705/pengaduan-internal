<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Akses Ditolak — Dinas Pertanian & Ketahanan Pangan Kota Palu</title>
    <meta name="theme-color" content="#2E7D5B">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sky-50:#F1F8E9; --sky-100:#E8F5E9; --sky-200:#C8E6C9; --sky-400:#A8D8B9; --sky-500:#4A9E6B; --sky-600:#2E7D5B; --sky-700:#1B5E20; --text-dark:#0F172A; --text-muted:#64748B; }
        * { -webkit-tap-highlight-color: transparent; }
        body { background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 50%, #F1F8E9 100%); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; padding:20px; }
        ::selection { background:#C8E6C9; }
        .card { background:#fff; padding:56px 44px; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.16), 0 8px 20px rgba(27,94,32,.08); max-width:480px; width:100%; text-align:center; border:1px solid #E8F5E9; animation: fadeUp .55s cubic-bezier(.22,1,.36,1) both; }
        @keyframes fadeUp { from { opacity:0; transform: translateY(16px);} to { opacity:1; transform:none; } }
        .icon-wrap { width:76px; height:76px; margin:0 auto 20px; display:flex; align-items:center; justify-content:center; background:#FEF2F2; border:1px solid #FECACA; border-radius:50%; font-size:34px; color:#EF4444; }
        h1 { font-size:72px; font-weight:800; color:var(--text-dark); margin:0; line-height:1; letter-spacing:-.04em; }
        h2 { font-size:22px; font-weight:800; color:var(--text-dark); margin:14px 0 10px; letter-spacing:-.02em; }
        p { color:var(--text-muted); font-size:14px; line-height:1.7; margin:0 0 28px; }
        .btn { display:inline-flex; align-items:center; gap:8px; background: linear-gradient(135deg, #4A9E6B, #2E7D5B); color:#fff; text-decoration:none; padding:12px 28px; border-radius:12px; font-weight:700; font-size:14px; box-shadow:0 8px 22px rgba(27,94,32,.3); transition: all .25s; }
        .btn:hover { background: linear-gradient(135deg, #2E7D5B, #1B5E20); transform: translateY(-2px); box-shadow:0 12px 28px rgba(27,94,32,.4); color:#fff; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon-wrap"><i class="bi bi-shield-exclamation"></i></div>
        <h1>403</h1>
        <h2>Akses Ditolak</h2>
        <p>Maaf, Anda tidak memiliki hak akses untuk membuka halaman ini. Jika ini adalah kesalahan, silakan hubungi administrator.</p>
        <a href="{{ url('/') }}" class="btn"><i class="bi bi-house-door-fill"></i> Kembali ke Dashboard</a>
    </div>
</body>
</html>

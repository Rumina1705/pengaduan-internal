<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Konfirmasi Login — {{ config('app.name') }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2E7D5B">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 45%, #F1F8E9 100%); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; padding:20px; }
        .card { width:100%; max-width:520px; background:#fff; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.18); border:1px solid #E8F5E9; padding:40px 36px; text-align:center; }
        .icon { width:64px; height:64px; border-radius:18px; display:flex; align-items:center; justify-content:center; color:#fff; font-size:28px; margin:0 auto 18px; }
        .icon.ok { background:linear-gradient(135deg,#A8D8B9,#4A9E6B); box-shadow:0 8px 20px rgba(27,94,32,.3); }
        .icon.no { background:linear-gradient(135deg,#FCA5A5,#EF4444); box-shadow:0 8px 20px rgba(239,68,68,.25); }
        h1 { font-weight:800; font-size:22px; margin:0 0 10px; color:#0F172A; }
        p { color:#64748B; font-size:14px; margin:0 0 20px; }
        .btn-primary { background: linear-gradient(135deg, #4A9E6B, #2E7D5B); border:none; font-weight:700; padding:12px 18px; border-radius:12px; color:#fff; text-decoration:none; display:inline-block; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon {{ $success ? 'ok' : 'no' }}">
            <i class="bi {{ $success ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
        </div>
        <h1>{{ $success ? 'Konfirmasi Berhasil' : 'Konfirmasi Login' }}</h1>
        <p>{{ $message }}</p>
        <a href="{{ route('login') }}" class="btn-primary"><i class="bi bi-arrow-left me-1"></i>Kembali ke Login</a>
    </div>
</body>
</html>
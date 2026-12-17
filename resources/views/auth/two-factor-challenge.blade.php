<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi 2FA — Dinas Pertanian & Ketahanan Pangan Kota Palu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2E7D5B">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 45%, #F1F8E9 100%); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; padding:20px; }
        .card { width:100%; max-width:460px; background:#fff; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.18); border:1px solid #E8F5E9; padding:40px 36px; }
        .icon { width:64px; height:64px; border-radius:18px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#A8D8B9,#4A9E6B); color:#fff; font-size:28px; margin:0 auto 18px; box-shadow:0 8px 20px rgba(27,94,32,.3); }
        h1 { font-weight:800; font-size:22px; text-align:center; margin:0 0 8px; color:#0F172A; }
        .subtitle { text-align:center; color:#64748B; font-size:14px; margin:0 0 24px; }
        .form-label { font-weight:600; font-size:13px; color:#0F172A; }
        .form-control { padding:12px 14px; border-radius:12px; border:1px solid #E2E8F0; font-size:18px; letter-spacing:.25em; text-align:center; }
        .form-control:focus { border-color:#4A9E6B; box-shadow:0 0 0 4px rgba(46,125,91,.14); }
        .btn-primary { background: linear-gradient(135deg, #4A9E6B, #2E7D5B); border:none; font-weight:700; padding:13px; border-radius:12px; width:100%; box-shadow:0 8px 22px rgba(27,94,32,.32); }
        .btn-primary:hover { background: linear-gradient(135deg, #2E7D5B, #1B5E20); }
        .alert { border-radius:12px; font-size:13px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="bi bi-envelope-check-fill"></i></div>
        <h1>Verifikasi Kode OTP</h1>
        <p class="subtitle">Kami telah mengirim kode OTP 6 digit ke email Anda. Masukkan kode tersebut untuk melanjutkan login (berlaku 5 menit).</p>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $errors->first() }}</span></div>
        @endif

        <form method="POST" action="{{ route('two-factor.verify') }}">
            @csrf
            <div class="mb-4">
                <label class="form-label">Kode OTP (6 digit)</label>
                <input type="text" name="code" class="form-control" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9 ]*" maxlength="8" required autofocus placeholder="000 000">
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Verifikasi & Masuk</button>
        </form>

        <form method="POST" action="{{ route('two-factor.resend') }}" class="mt-3">
            @csrf
            <button type="submit" class="btn btn-outline-secondary w-100" style="border-radius:12px; font-weight:600;"><i class="bi bi-arrow-repeat me-1"></i> Kirim Ulang Kode OTP</button>
        </form>

        <p class="text-center mt-4 mb-0" style="font-size:13px; color:#64748B;">
            <a href="{{ route('login') }}" style="color:#2E7D5B; font-weight:700; text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali ke login</a>
        </p>
    </div>
</body>
</html>

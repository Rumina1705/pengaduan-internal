<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Reset Password — Dinas Pertanian & Ketahanan Pangan Kota Palu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2E7D5B">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 45%, #F1F8E9 100%); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; padding:20px; }
        .card { width:100%; max-width:480px; background:#fff; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.18); border:1px solid #E8F5E9; padding:40px 36px; }
        .icon { width:64px; height:64px; border-radius:18px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#A8D8B9,#4A9E6B); color:#fff; font-size:28px; margin:0 auto 18px; box-shadow:0 8px 20px rgba(27,94,32,.3); }
        h1 { font-weight:800; font-size:22px; text-align:center; margin:0 0 8px; color:#0F172A; }
        .subtitle { text-align:center; color:#64748B; font-size:14px; margin:0 0 24px; line-height:1.6; }
        .form-label { font-weight:600; font-size:13px; color:#0F172A; }
        .form-control { padding:12px 14px; border-radius:12px; border:1px solid #E2E8F0; font-size:14px; }
        .form-control:focus { border-color:#4A9E6B; box-shadow:0 0 0 4px rgba(46,125,91,.14); }
        .btn-primary { background: linear-gradient(135deg, #4A9E6B, #2E7D5B); border:none; font-weight:700; padding:13px; border-radius:12px; width:100%; box-shadow:0 8px 22px rgba(27,94,32,.32); }
        .btn-primary:hover { background: linear-gradient(135deg, #2E7D5B, #1B5E20); }
        .alert { border-radius:12px; font-size:13px; }
        .link-text { color:#2E7D5B; font-weight:700; text-decoration:none; }
        .link-text:hover { color:#1B5E20; text-decoration:underline; }
        .password-wrapper { position:relative; }
        .password-wrapper .form-control { padding-right:48px; }
        .toggle-password { position:absolute; right:6px; top:50%; transform:translateY(-50%); background:transparent; border:none; padding:6px; cursor:pointer; color:#64748B; display:flex; align-items:center; justify-content:center; border-radius:8px; transition: all .2s; }
        .toggle-password:hover { color:#2E7D5B; background:#F1F8E9; }
        .toggle-password svg { width:20px; height:20px; }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h1>Atur Ulang Password</h1>
        <p class="subtitle">Masukkan password baru untuk akun Anda. Password harus minimal 8 karakter dan mengandung huruf, angka, serta simbol.</p>

        @if ($errors->any())
            <div class="alert alert-danger py-2 px-3"><ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $email) }}" required autofocus placeholder="nama@kantor.com" autocomplete="email">
            </div>
            <div class="mb-3">
                <label class="form-label">Password Baru</label>
                <div class="password-wrapper">
                    <input type="password" name="password" id="reset-password" class="form-control" required placeholder="Password baru" autocomplete="new-password">
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('reset-password', this)" aria-label="Tampilkan password" title="Tampilkan password">
                        <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
            </div>
            <div class="mb-4">
                <label class="form-label">Konfirmasi Password Baru</label>
                <div class="password-wrapper">
                    <input type="password" name="password_confirmation" id="reset-password-confirmation" class="form-control" required placeholder="Ulangi password baru" autocomplete="new-password">
                    <button type="button" class="toggle-password" onclick="togglePasswordVisibility('reset-password-confirmation', this)" aria-label="Tampilkan password" title="Tampilkan password">
                        <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                    </button>
                </div>
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-check-circle me-1"></i> Reset Password</button>
        </form>

        <p class="text-center mt-4 mb-0" style="font-size:13px; color:#64748B;">
            <a href="{{ route('login') }}" class="link-text"><i class="bi bi-arrow-left me-1"></i>Kembali ke login</a>
        </p>
    </div>

    <script>
        function togglePasswordVisibility(inputId, btn) {
            const input = document.getElementById(inputId);
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            const eye = btn.querySelector('.icon-eye');
            const eyeSlash = btn.querySelector('.icon-eye-slash');
            if (eye && eyeSlash) {
                eye.style.display = isPassword ? 'none' : 'block';
                eyeSlash.style.display = isPassword ? 'block' : 'none';
            }
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
            btn.setAttribute('title', isPassword ? 'Sembunyikan password' : 'Tampilkan password');
        }
    </script>
</body>
</html>

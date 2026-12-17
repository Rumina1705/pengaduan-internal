<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Daftar — Dinas Pertanian & Ketahanan Pangan Kota Palu</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#2E7D5B">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;0,800;1,400&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root { --sky-50:#F1F8E9; --sky-100:#E8F5E9; --sky-200:#C8E6C9; --sky-400:#A8D8B9; --sky-500:#4A9E6B; --sky-600:#2E7D5B; --sky-700:#1B5E20; --text-dark:#0F172A; --text-muted:#64748B; --border:#E8F5E9; }
        * { -webkit-tap-highlight-color: transparent; }
        body { background: linear-gradient(135deg, #E8F5E9 0%, #F1F8E9 45%, #F1F8E9 100%); font-family:'Plus Jakarta Sans',sans-serif; min-height:100vh; display:flex; align-items:center; justify-content:center; margin:0; padding:20px; }
        ::selection { background:#C8E6C9; }

        .auth-container { display:flex; background:#fff; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.18), 0 8px 20px rgba(27,94,32,.1); width:100%; max-width:940px; overflow:hidden; min-height:620px; border:1px solid #E8F5E9; animation: fadeUp .6s cubic-bezier(.22,1,.36,1) both; }
        @keyframes fadeUp { from { opacity:0; transform: translateY(18px);} to { opacity:1; transform:none; } }

        .auth-visual { width:46%; background: linear-gradient(150deg, #4A9E6B 0%, #A8D8B9 55%, #C8E6C9 100%); color:#fff; padding:56px 46px; display:flex; flex-direction:column; justify-content:center; align-items:flex-start; position:relative; overflow:hidden; animation: slideInLeft .7s cubic-bezier(.22,1,.36,1) both; }
        @keyframes slideInLeft { from { opacity:0; transform: translateX(-24px);} to { opacity:1; transform:none; } }
        .auth-visual::before { content:''; position:absolute; width:340px; height:340px; background:rgba(255,255,255,.12); border-radius:50%; bottom:-120px; left:-120px; }
        .auth-visual::after { content:''; position:absolute; width:220px; height:220px; background:rgba(255,255,255,.08); border-radius:50%; top:-80px; right:-60px; }

        .visual-badge { display:inline-flex; align-items:center; gap:8px; background:rgba(255,255,255,.15); border:1px solid rgba(255,255,255,.25); padding:7px 14px; border-radius:999px; font-size:12px; font-weight:700; letter-spacing:.06em; text-transform:uppercase; position:relative; z-index:1; margin-bottom:20px; }
        .auth-visual h2 { font-weight:800; font-size:32px; line-height:1.2; letter-spacing:-.02em; margin:0 0 14px; position:relative; z-index:1; }
        .auth-visual p { font-size:15px; line-height:1.7; color:rgba(255,255,255,.9); margin:0 0 30px; position:relative; z-index:1; }
        .visual-features { list-style:none; padding:0; margin:0; position:relative; z-index:1; display:flex; flex-direction:column; gap:12px; }
        .visual-features li { display:flex; align-items:center; gap:12px; font-size:14px; font-weight:500; }
        .feature-icon { width:36px; height:36px; flex-shrink:0; display:flex; align-items:center; justify-content:center; background:rgba(255,255,255,.16); border:1px solid rgba(255,255,255,.22); border-radius:10px; font-size:16px; }

        .auth-form { width:54%; padding:44px 48px; display:flex; flex-direction:column; justify-content:center; animation: slideInRight .7s cubic-bezier(.22,1,.36,1) both; }
        @keyframes slideInRight { from { opacity:0; transform: translateX(24px);} to { opacity:1; transform:none; } }

        .form-logo { display:flex; align-items:center; gap:12px; margin-bottom:26px; }
        .logo-icon { width:44px; height:44px; display:flex; align-items:center; justify-content:center; background: linear-gradient(135deg, #A8D8B9, #4A9E6B); border-radius:12px; font-size:20px; color:#fff; box-shadow:0 8px 20px rgba(27,94,32,.35); }
        .logo-text { line-height:1.2; }
        .logo-text strong { display:block; font-size:15px; font-weight:800; letter-spacing:-.01em; }
        .logo-text span { font-size:11px; color:var(--text-muted); font-weight:600; letter-spacing:.06em; text-transform:uppercase; }

        h1 { font-weight:800; font-size:24px; letter-spacing:-.02em; color:var(--text-dark); margin:0 0 6px; }
        .subtitle { color:var(--text-muted); font-size:13px; margin:0 0 20px; }

        .privacy-note { display:flex; gap:10px; font-size:12px; color:#1B5E20; background:#F1F8E9; padding:12px 14px; border-radius:12px; margin-bottom:20px; border:1px solid #C8E6C9; line-height:1.5; }
        .privacy-note i { font-size:16px; flex-shrink:0; margin-top:1px; }

        .form-label { font-weight:600; font-size:13px; color:var(--text-dark); margin-bottom:6px; }
        .form-control { padding:11px 14px; border-radius:12px; border:1px solid #E2E8F0; font-size:14px; transition: all .2s; background:#fff; }
        .form-control:focus { border-color:var(--sky-500); box-shadow:0 0 0 4px rgba(46,125,91,.14); outline:none; }
        .form-control::placeholder { color:#CBD5E1; }

        .btn-primary { background: linear-gradient(135deg, #4A9E6B, #2E7D5B); border:none; font-weight:700; padding:13px; border-radius:12px; margin-top:6px; font-size:15px; box-shadow:0 8px 22px rgba(27,94,32,.32); transition: all .25s; }
        .btn-primary:hover { background: linear-gradient(135deg, #2E7D5B, #1B5E20); transform: translateY(-2px); box-shadow:0 12px 28px rgba(27,94,32,.42); }
        .link-text { color:var(--sky-600); font-weight:700; }
        .link-text:hover { color:var(--sky-700); text-decoration:underline; }

        .password-wrapper { position:relative; }
        .password-wrapper .form-control { padding-right:48px; }
        .toggle-password { position:absolute; right:6px; top:50%; transform:translateY(-50%); background:transparent; border:none; padding:6px; cursor:pointer; color:#64748B; display:flex; align-items:center; justify-content:center; border-radius:8px; transition: all .2s; }
        .toggle-password:hover { color:var(--sky-600); background:var(--sky-50); }
        .toggle-password svg { width:20px; height:20px; }
        .alert { border-radius:12px; font-size:13px; }

        @media (max-width:768px){
            .auth-container { flex-direction:column; max-width:460px; min-height:0; }
            .auth-form { width:100%; padding:36px 28px; }
            .auth-visual { display:none; }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-visual">
            <span class="visual-badge">✦ Privasi Terjamin</span>
            <h2>Lindungi identitas Anda, suarakan kebenaran</h2>
            <p>Setiap laporan yang Anda buat bersifat anonim. Admin hanya melihat isi laporan — tanpa pernah tahu siapa pelapornya.</p>
            <ul class="visual-features">
                <li><span class="feature-icon"><i class="bi bi-eye-slash-fill"></i></span> Identitas tidak pernah terungkap</li>
                <li><span class="feature-icon"><i class="bi bi-shield-lock-fill"></i></span> Data terenkripsi & aman</li>
                <li><span class="feature-icon"><i class="bi bi-heart-fill"></i></span> Suara Anda didengar & ditindaklanjuti</li>
            </ul>
        </div>

        <div class="auth-form">
            <div class="form-logo">
                <div class="logo-icon"><i class="bi bi-megaphone-fill"></i></div>
                <div class="logo-text"><strong style="font-size:13px; line-height:1.25;">Dinas Pertanian &amp; Ketahanan Pangan Kota Palu</strong><span>Sistem Pelaporan Pegawai</span></div>
            </div>
            <h1>Buat akun baru 🚀</h1>
            <p class="subtitle">Isi data diri Anda untuk mulai melapor.</p>

            <div class="privacy-note"><i class="bi bi-info-circle-fill"></i><span><strong>Catatan Privasi:</strong> Nama dan email Anda tidak akan ditampilkan kepada admin.</span></div>

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3"><ul class="mb-0 ps-3">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif

            <form method="POST" action="{{ route('register.attempt') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="Nama Anda">
                </div>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="nama@kantor.com">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password <span style="font-weight:400; color:var(--text-muted); font-size:12px;">(min. 8 karakter, kombinasi huruf, angka & simbol)</span></label>
                    <div class="password-wrapper">
                        <input type="password" name="password" id="register-password" class="form-control" required placeholder="Buat password" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('register-password', this)" aria-label="Tampilkan password" title="Tampilkan password">
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Konfirmasi Password</label>
                    <div class="password-wrapper">
                        <input type="password" name="password_confirmation" id="register-password-confirmation" class="form-control" required placeholder="Ulangi password" autocomplete="new-password">
                        <button type="button" class="toggle-password" onclick="togglePasswordVisibility('register-password-confirmation', this)" aria-label="Tampilkan password" title="Tampilkan password">
                            <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                        </button>
                    </div>
                </div>
                <div class="mb-3">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="terms" id="terms" value="1" {{ old('terms') ? 'checked' : '' }} required style="border-color:#C8E6C9;">
                        <label class="form-check-label" for="terms" style="font-size:13px; color:var(--text-muted); line-height:1.6;">
                            Saya menyetujui <a href="{{ route('terms.service') }}" class="link-text" target="_blank">Ketentuan Layanan</a> dan <a href="{{ route('terms.conditions') }}" class="link-text" target="_blank">Syarat &amp; Ketentuan</a>.
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-rocket-takeoff me-1"></i> Daftar Sekarang</button>
            </form>

            <p class="text-center mt-4 mb-0" style="font-size:13px; color:var(--text-muted);">
                Sudah punya akun? <a href="{{ route('login') }}" class="link-text">Masuk di sini</a>
            </p>
        </div>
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

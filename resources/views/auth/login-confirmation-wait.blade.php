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
        .card { width:100%; max-width:520px; background:#fff; border-radius:24px; box-shadow:0 24px 60px rgba(27,94,32,.18); border:1px solid #E8F5E9; padding:40px 36px; }
        .icon { width:64px; height:64px; border-radius:18px; display:flex; align-items:center; justify-content:center; background:linear-gradient(135deg,#A8D8B9,#4A9E6B); color:#fff; font-size:28px; margin:0 auto 18px; box-shadow:0 8px 20px rgba(27,94,32,.3); }
        h1 { font-weight:800; font-size:22px; text-align:center; margin:0 0 8px; color:#0F172A; }
        .subtitle { text-align:center; color:#64748B; font-size:14px; margin:0 0 20px; }
        .info { background:#F8FAFC; border:1px solid #E2E8F0; border-radius:14px; padding:14px 16px; font-size:13px; color:#334155; }
        .info div + div { margin-top:6px; }
        .spinner { width:18px; height:18px; border:2px solid #C8E6C9; border-top-color:#2E7D5B; border-radius:50%; animation: spin 1s linear infinite; display:inline-block; vertical-align:middle; margin-right:8px; }
        @keyframes spin { to { transform: rotate(360deg); } }
        .status { text-align:center; font-size:13px; color:#2E7D5B; font-weight:600; margin-top:18px; }
        .alert { border-radius:12px; font-size:13px; }
        @media (max-width:768px){
            .auth-container { flex-direction:column; max-width:460px; min-height:0; }
            .auth-form { width:100%; padding:36px 28px; }
            .auth-visual { display:none; }
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="icon"><i class="bi bi-shield-lock-fill"></i></div>
        <h1>Konfirmasi Keamanan Login</h1>
        <p class="subtitle">Kami telah mengirim email <strong>"Apakah Ini Anda?"</strong> ke <strong>{{ $email }}</strong>. Silakan buka email dan pilih <strong>IYA, INI SAYA</strong> untuk melanjutkan ke verifikasi OTP, atau <strong>BUKAN SAYA</strong> jika bukan Anda.</p>

        @if (session('success'))
            <div class="alert alert-success d-flex align-items-center gap-2 py-2 px-3"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger d-flex align-items-center gap-2 py-2 px-3"><i class="bi bi-exclamation-circle-fill"></i><span>{{ $errors->first() }}</span></div>
        @endif

        <div class="info">
            <div><strong>Waktu:</strong> {{ $confirmation->created_at->timezone(config('app.timezone'))->format('d M Y H:i:s') }}</div>
            <div><strong>IP:</strong> {{ $confirmation->ip_address ?: '-' }}</div>
            <div><strong>Perangkat:</strong> {{ $confirmation->device_type ?: '-' }}</div>
            <div><strong>Browser:</strong> {{ $confirmation->browser ?: '-' }}</div>
            <div><strong>Sistem Operasi:</strong> {{ $confirmation->platform ?: '-' }}</div>
        </div>

        <div class="status" id="statusText"><span class="spinner"></span>Menunggu konfirmasi dari email...</div>

        <p class="text-center mt-4 mb-0" style="font-size:13px; color:#64748B;">
            <a href="{{ route('login') }}" style="color:#2E7D5B; font-weight:700; text-decoration:none;"><i class="bi bi-arrow-left me-1"></i>Kembali ke login</a>
        </p>
    </div>

    <script>
        setInterval(async () => {
            try {
                const response = await fetch("{{ route('login.confirm.check-status') }}", {
                    headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });
                const data = await response.json();

                if (data.status === 'confirmed') {
                    // Hentikan polling dan pindah ke halaman OTP
                    window.location.href = "{{ route('two-factor.challenge') }}";
                }
                // JIKA 'pending', JANGAN LAKUKAN APA-APA (biarkan menunggu)
            } catch (error) {
                console.error("Polling error", error);
            }
        }, 3000);
    </script>
</body>
</html>
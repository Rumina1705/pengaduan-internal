@extends('layouts.app')

@section('title', 'Keamanan 2FA')
@section('page-title', 'Keamanan 2FA')

@section('content')
<div class="card p-4 p-md-5" style="max-width:760px;">
    <div class="d-flex align-items-start gap-3 mb-4 pb-3" style="border-bottom:1px solid var(--border);">
        <div class="stat-icon" style="width:52px; height:52px; border-radius:14px;"><i class="bi bi-envelope-check-fill" style="font-size:22px;"></i></div>
        <div>
            <h2 class="card-title mb-1" style="font-size:20px;">Autentikasi Dua Faktor (2FA) — OTP Email</h2>
            <p class="mb-0 text-muted" style="font-size:13px;">Saat login, sistem akan mengirim kode OTP 6 digit ke email <strong>{{ auth()->user()->email }}</strong>. Masukkan kode tersebut untuk menyelesaikan login.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill mt-1"></i><ul class="mb-0 ps-3">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    @if ($enabled)
        <div class="d-flex align-items-center gap-2 p-3 mb-4" style="background:#ECFDF5; border:1px solid #A7F3D0; border-radius:12px;">
            <i class="bi bi-patch-check-fill" style="color:#059669; font-size:20px;"></i>
            <div>
                <div style="font-weight:700; color:#065F46;">2FA Email Aktif</div>
                <div style="font-size:13px; color:#047857;">Akun Anda dilindungi 2FA. Setiap login akan diminta kode OTP yang dikirim ke email Anda (berlaku 1 menit).</div>
            </div>
        </div>

        <form method="POST" action="{{ route('security.2fa.disable') }}" onsubmit="return confirm('Nonaktifkan 2FA Email? Keamanan akun akan berkurang.');">
            @csrf
            <div class="mb-3" style="max-width:360px;">
                <label class="form-label">Konfirmasi Password untuk Menonaktifkan</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan password Anda">
            </div>
            <button type="submit" class="btn btn-outline-danger"><i class="bi bi-shield-x me-1"></i> Nonaktifkan 2FA Email</button>
        </form>
    @else
        <div class="d-flex align-items-center gap-2 p-3 mb-4" style="background:#FFFBEB; border:1px solid #FDE68A; border-radius:12px;">
            <i class="bi bi-exclamation-triangle-fill" style="color:#D97706; font-size:20px;"></i>
            <div>
                <div style="font-weight:700; color:#92400E;">2FA Email Belum Aktif</div>
                <div style="font-size:13px; color:#B45309;">Aktifkan 2FA Email untuk menerima kode OTP melalui email setiap kali login.</div>
            </div>
        </div>

        <form method="POST" action="{{ route('security.2fa.enable') }}" style="max-width:420px;">
            @csrf
            <div class="mb-3">
                <label class="form-label">Konfirmasi Password untuk Mengaktifkan</label>
                <input type="password" name="password" class="form-control" required autocomplete="current-password" placeholder="Masukkan password Anda">
            </div>
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-shield-plus me-1"></i> Aktifkan 2FA Email</button>
        </form>
    @endif

    <div class="mt-4 pt-3" style="border-top:1px solid var(--border); font-size:13px; color:var(--text-muted);">
        <i class="bi bi-info-circle me-1" style="color:var(--sky-600);"></i>
        <strong>Info keamanan lain:</strong> Sesi otomatis logout setelah <strong>30 detik</strong> tidak ada aktivitas. Akun akan <strong>diblokir permanen</strong> setelah 3 kali percobaan login gagal (hubungi superadmin/administrator untuk membuka blokir).
    </div>
</div>
@endsection

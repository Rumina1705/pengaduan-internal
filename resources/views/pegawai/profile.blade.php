@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Profil Saya')

@section('content')
<style>
    .password-wrapper { position:relative; }
    .password-wrapper .form-control { padding-right:48px; }
    .toggle-password {
        position:absolute; right:6px; top:50%; transform:translateY(-50%);
        background:transparent; border:none; padding:6px; cursor:pointer;
        color:#64748B; display:flex; align-items:center; justify-content:center; border-radius:8px; transition: all .2s;
    }
    .toggle-password:hover { color: var(--sky-600); background: var(--sky-50); }
    .toggle-password svg { width:20px; height:20px; }
</style>

<div class="card p-4 p-md-5" style="max-width:700px;">
    <div class="d-flex align-items-start gap-3 mb-4 pb-3" style="border-bottom:1px solid var(--border);">
        <div class="stat-icon" style="width:52px; height:52px; border-radius:14px;"><i class="bi bi-person-circle" style="font-size:22px;"></i></div>
        <div>
            <h2 class="card-title mb-1" style="font-size:20px;">Pengaturan Profil</h2>
            <p class="mb-0 text-muted" style="font-size:13px;">Perbarui data diri dan keamanan akun Anda.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success d-flex align-items-center gap-2"><i class="bi bi-check-circle-fill"></i><span>{{ session('success') }}</span></div>
    @endif
    @if ($errors->any())
        <div class="alert alert-danger d-flex gap-2"><i class="bi bi-exclamation-triangle-fill mt-1"></i><ul class="mb-0 ps-3">@foreach ($errors->all() as $err)<li>{{ $err }}</li>@endforeach</ul></div>
    @endif

    <form method="POST" action="{{ route('pegawai.profile.update') }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-person me-1" style="color:var(--sky-500);"></i> Nama Lengkap</label>
            <input type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required>
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-envelope me-1" style="color:var(--sky-500);"></i> Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
        </div>

        <div class="d-flex align-items-center gap-3 my-4">
            <hr class="flex-grow-1" style="border-color: var(--border); margin:0;">
            <span class="text-muted fw-semibold" style="font-size:11px; letter-spacing:.08em; text-transform:uppercase; white-space:nowrap;"><i class="bi bi-shield-lock me-1"></i>Keamanan</span>
            <hr class="flex-grow-1" style="border-color: var(--border); margin:0;">
        </div>

        <div class="d-flex gap-2 p-3 mb-4" style="background:#F1F8E9; border:1px solid var(--sky-100); border-radius:12px; font-size:13px; color: var(--text-muted);">
            <i class="bi bi-info-circle-fill flex-shrink-0 mt-1" style="color: var(--sky-600);"></i>
            <span>Biarkan kosong jika tidak ingin mengubah password. Password baru harus <strong>minimal 8 karakter</strong> dan mengandung kombinasi <strong>huruf, angka, dan simbol</strong>. <strong>Setelah mengubah password, Anda harus login kembali</strong> demi keamanan akun.</span>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-key me-1" style="color:var(--sky-500);"></i> Password Lama</label>
            <div class="password-wrapper">
                <input type="password" name="current_password" id="profile-current-password" class="form-control" autocomplete="current-password">
                <button type="button" class="toggle-password" onclick="togglePasswordVisibility('profile-current-password', this)" aria-label="Tampilkan password" title="Tampilkan password">
                    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label"><i class="bi bi-key-fill me-1" style="color:var(--sky-500);"></i> Password Baru <span class="text-muted fw-normal">(min. 8 karakter, wajib huruf, angka & simbol)</span></label>
            <div class="password-wrapper">
                <input type="password" name="new_password" id="profile-new-password" class="form-control" autocomplete="new-password">
                <button type="button" class="toggle-password" onclick="togglePasswordVisibility('profile-new-password', this)" aria-label="Tampilkan password" title="Tampilkan password">
                    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label"><i class="bi bi-check2-square me-1" style="color:var(--sky-500);"></i> Konfirmasi Password Baru</label>
            <div class="password-wrapper">
                <input type="password" name="new_password_confirmation" id="profile-new-password-confirmation" class="form-control" autocomplete="new-password">
                <button type="button" class="toggle-password" onclick="togglePasswordVisibility('profile-new-password-confirmation', this)" aria-label="Tampilkan password" title="Tampilkan password">
                    <svg class="icon-eye" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <svg class="icon-eye-slash" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" style="display:none;"><path stroke-linecap="round" stroke-linejoin="round" d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 16.338 7.244 19.5 12 19.5c.993 0 1.953-.138 2.863-.395M6.228 6.228A10.45 10.45 0 0112 4.5c4.756 0 8.773 3.162 10.065 7.498a10.523 10.523 0 01-4.293 5.774M6.228 6.228L3 3m3.228 3.228l3.65 3.65m7.894 7.894L21 21m-3.228-3.228l-3.65-3.65m0 0a3 3 0 10-4.243-4.243m4.242 4.242L9.88 9.88"/></svg>
                </button>
            </div>
        </div>

        <div class="d-flex gap-2 pt-2" style="border-top:1px solid var(--border);">
            <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Simpan Perubahan</button>
        </div>
    </form>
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
@endsection

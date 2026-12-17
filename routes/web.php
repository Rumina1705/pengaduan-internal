<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman awal diarahkan sesuai status login
Route::get('/', function () {
    if (auth()->check()) {
        $user = auth()->user();
        // Jika sudah login, arahkan ke dashboard masing-masing
        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('pegawai.dashboard');
    }

    // Jika belum login, arahkan ke halaman login
    return redirect()->route('login');
});

// Halaman legal (dapat diakses publik)
Route::view('/terms-of-service', 'legal.terms-of-service')->name('terms.service');
Route::view('/terms-and-conditions', 'legal.terms-and-conditions')->name('terms.conditions');

// Halaman login:
// - User belum login: tampilkan form login seperti biasa.
// - User sudah login + datang dari tab terkunci (from_locked=1): tetap tampilkan form login
//   agar tab lama bisa "kembali ke login" tanpa logout (agar tab baru tetap aktif).
// - User sudah login tanpa from_locked: redirect ke dashboard (ditangani di controller).
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Guest (belum login) bisa akses login & register
Route::middleware('guest')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');

    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])
        ->middleware('throttle:10,1')
        ->name('register.attempt');

    // Lupa / Reset Password
    Route::get('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'showForgot'])
        ->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\PasswordResetController::class, 'sendResetLink'])
        ->middleware('throttle:5,1')
        ->name('password.email');
    Route::get('/reset-password/{token}', [\App\Http\Controllers\PasswordResetController::class, 'showReset'])
        ->name('password.reset');
    Route::post('/reset-password', [\App\Http\Controllers\PasswordResetController::class, 'reset'])
        ->middleware('throttle:5,1')
        ->name('password.update');

    // Konfirmasi identitas login melalui email ("Apakah Ini Anda?")
    Route::get('/login/confirm/wait', [\App\Http\Controllers\LoginConfirmationController::class, 'wait'])
        ->name('login.confirm.wait');
    Route::get('/login/confirm/status', [\App\Http\Controllers\LoginConfirmationController::class, 'status'])
        ->middleware('throttle:30,1')
        ->name('login.confirm.status');
    Route::get('/login/confirm/{token}/approve', [\App\Http\Controllers\LoginConfirmationController::class, 'approve'])
        ->middleware('throttle:20,1')
        ->name('login.confirm.approve');
    Route::get('/login/confirm/{token}/deny', [\App\Http\Controllers\LoginConfirmationController::class, 'deny'])
        ->middleware('throttle:20,1')
        ->name('login.confirm.deny');

    // Endpoint cek status konfirmasi (dipanggil oleh tab login awal via polling setiap 3 detik)
    Route::get('/login/confirm/check-status', [\App\Http\Controllers\LoginConfirmationController::class, 'checkStatus'])
        ->name('login.confirm.check-status');

    // Tantangan 2FA (OTP Email) setelah password benar
    Route::get('/two-factor-challenge', [\App\Http\Controllers\TwoFactorController::class, 'challenge'])
        ->name('two-factor.challenge');
    Route::post('/two-factor-challenge', [\App\Http\Controllers\TwoFactorController::class, 'verifyChallenge'])
        ->middleware('throttle:10,1')
        ->name('two-factor.verify');
    Route::post('/two-factor-challenge/resend', [\App\Http\Controllers\TwoFactorController::class, 'resend'])
        ->middleware('throttle:3,1')
        ->name('two-factor.resend');
});

// Logout (harus login dulu)
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Pengaturan keamanan 2FA (TOTP) — bisa diakses semua user yang sudah login
Route::middleware('auth')->prefix('security')->group(function () {
    Route::get('/two-factor', [\App\Http\Controllers\TwoFactorController::class, 'settings'])
        ->name('security.2fa.settings');
    Route::post('/two-factor/enable', [\App\Http\Controllers\TwoFactorController::class, 'enable'])
        ->name('security.2fa.enable');
    Route::post('/two-factor/confirm', [\App\Http\Controllers\TwoFactorController::class, 'confirm'])
        ->name('security.2fa.confirm');
    Route::post('/two-factor/disable', [\App\Http\Controllers\TwoFactorController::class, 'disable'])
        ->name('security.2fa.disable');
});

// Dashboard & menu admin: superadmin bisa lihat (read-only), hanya admin yang bisa memproses
Route::middleware(['auth'])->prefix('admin')->group(function () {
    // Lihat saja (admin & superadmin)
    Route::middleware('role:admin,superadmin')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])
            ->name('admin.dashboard');

        // Pengaduan (belum selesai: Menunggu, Sedang Ditinjau, Diproses)
        Route::get('/complaints', [\App\Http\Controllers\Admin\ComplaintController::class, 'index'])
            ->name('admin.complaints.index');
        // Pengaduan yang sudah selesai / ditolak (arsip)
        Route::get('/complaints/completed', [\App\Http\Controllers\Admin\ComplaintController::class, 'completed'])
            ->name('admin.complaints.completed');
        Route::get('/complaints/{complaint}', [\App\Http\Controllers\Admin\ComplaintController::class, 'show'])
            ->name('admin.complaints.show');

        // Kategori (daftar)
        Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])
            ->name('admin.categories.index');
    });

    // Proses/tindakan (hanya admin)
    Route::middleware('role:admin')->group(function () {
        Route::put('/complaints/{complaint}', [\App\Http\Controllers\Admin\ComplaintController::class, 'update'])
            ->name('admin.complaints.update');

        Route::get('/categories/create', [\App\Http\Controllers\Admin\CategoryController::class, 'create'])
            ->name('admin.categories.create');
        Route::post('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'store'])
            ->name('admin.categories.store');
        Route::get('/categories/{category}/edit', [\App\Http\Controllers\Admin\CategoryController::class, 'edit'])
            ->name('admin.categories.edit');
        Route::put('/categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'update'])
            ->name('admin.categories.update');
        Route::delete('/categories/{category}', [\App\Http\Controllers\Admin\CategoryController::class, 'destroy'])
            ->name('admin.categories.destroy');
    });
});

// Superadmin (log aktivitas & buka blokir akun)
Route::middleware(['auth', 'role:superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Superadmin\DashboardController::class, 'index'])
        ->name('dashboard');
    Route::get('/activity-logs', [\App\Http\Controllers\Superadmin\ActivityLogController::class, 'index'])
        ->name('activity-logs.index');
    Route::get('/users', [\App\Http\Controllers\Superadmin\UserController::class, 'index'])
        ->name('users.index');
    Route::post('/users/{user}/unblock', [\App\Http\Controllers\Superadmin\UserController::class, 'unblock'])
        ->name('users.unblock');
});

// Dashboard pegawai (hanya pegawai)
Route::middleware(['auth', 'role:pegawai'])->prefix('pegawai')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Pegawai\DashboardController::class, 'index'])
    ->name('pegawai.dashboard');

    // Pengaduan
    Route::get('/complaints/create', [\App\Http\Controllers\Pegawai\ComplaintController::class, 'create'])
        ->name('pegawai.complaints.create');
    Route::post('/complaints', [\App\Http\Controllers\Pegawai\ComplaintController::class, 'store'])
        ->name('pegawai.complaints.store');
    Route::get('/complaints', [\App\Http\Controllers\Pegawai\ComplaintController::class, 'index'])
        ->name('pegawai.complaints.index');
    Route::get('/complaints/{complaint}', [\App\Http\Controllers\Pegawai\ComplaintController::class, 'show'])
        ->name('pegawai.complaints.show');
    Route::delete('/complaints/{complaint}', [\App\Http\Controllers\Pegawai\ComplaintController::class, 'destroy'])
        ->name('pegawai.complaints.destroy');
        // Profil
    Route::get('/profile', [\App\Http\Controllers\Pegawai\ProfileController::class, 'edit'])
        ->name('pegawai.profile.edit');
    Route::put('/profile', [\App\Http\Controllers\Pegawai\ProfileController::class, 'update'])
        ->name('pegawai.profile.update');
    
});
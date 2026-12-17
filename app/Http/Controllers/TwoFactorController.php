<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorOtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class TwoFactorController extends Controller
{
    /**
     * Halaman pengaturan 2FA Email (untuk user yang sudah login).
     */
    public function settings()
    {
        $user = auth()->user();

        return view('security.two-factor', [
            'enabled' => $user->hasTwoFactorEnabled(),
        ]);
    }

    /**
     * Aktifkan 2FA Email (wajib konfirmasi password).
     */
    public function enable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Masukkan password untuk mengaktifkan 2FA Email.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        if ($user->hasTwoFactorEnabled()) {
            return back()->withErrors(['two_factor' => '2FA Email sudah aktif.']);
        }

        $user->forceFill([
            'two_factor_confirmed_at' => now(),
            'two_factor_secret' => null,
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        return redirect()->route('security.2fa.settings')
            ->with('success', '2FA Email berhasil diaktifkan. Setiap login Anda akan menerima kode OTP melalui email.');
    }

    /**
     * Kompatibilitas route lama (confirm) — dialihkan ke settings.
     */
    public function confirm(Request $request)
    {
        return redirect()->route('security.2fa.settings');
    }

    /**
     * Nonaktifkan 2FA Email (wajib konfirmasi password).
     */
    public function disable(Request $request)
    {
        $request->validate([
            'password' => 'required|string',
        ], [
            'password.required' => 'Masukkan password untuk menonaktifkan 2FA Email.',
        ]);

        $user = auth()->user();

        if (!Hash::check($request->input('password'), $user->password)) {
            return back()->withErrors(['password' => 'Password salah.']);
        }

        $user->forceFill([
            'two_factor_confirmed_at' => null,
            'two_factor_secret' => null,
            'two_factor_code' => null,
            'two_factor_expires_at' => null,
        ])->save();

        return redirect()->route('security.2fa.settings')
            ->with('success', '2FA Email telah dinonaktifkan.');
    }

    /**
     * Form tantangan OTP Email saat login.
     */
    public function challenge(Request $request)
    {
        if (!$request->session()->has('2fa:user:id')) {
            return redirect()->route('login');
        }

        return view('auth.two-factor-challenge');
    }

    /**
     * Verifikasi kode OTP Email saat login.
     */
    public function verifyChallenge(Request $request)
    {
        $request->validate([
            'code' => 'required|string',
        ], [
            'code.required' => 'Kode OTP wajib diisi.',
        ]);

        $userId = $request->session()->get('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi 2FA kedaluwarsa. Silakan login kembali.']);
        }

        $user = User::find($userId);
        if (!$user) {
            $request->session()->forget(['2fa:user:id', '2fa:attempts', '2fa:remember', '2fa:resends']);
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi tidak valid. Silakan login kembali.']);
        }

        $code = preg_replace('/\s+/', '', (string) $request->input('code'));

        if (!$user->two_factor_code || !$user->two_factor_expires_at || now()->greaterThan($user->two_factor_expires_at)) {
            $user->resetTwoFactorCode();
            $request->session()->forget(['2fa:user:id', '2fa:attempts', '2fa:remember']);
            return redirect()->route('login')->withErrors(['email' => 'Kode OTP kedaluwarsa. Silakan login kembali untuk meminta kode baru.']);
        }

        $maxAttempts = 5;
        $attempts = (int) $request->session()->get('2fa:attempts', 0);

        if (!Hash::check($code, $user->two_factor_code)) {
            $attempts++;
            $request->session()->put('2fa:attempts', $attempts);

            if ($attempts >= $maxAttempts) {
                $user->resetTwoFactorCode();
                $request->session()->forget(['2fa:user:id', '2fa:attempts', '2fa:remember']);
                return redirect()->route('login')->withErrors([
                    'email' => 'Terlalu banyak percobaan kode OTP yang salah. Silakan login kembali untuk meminta kode baru.',
                ]);
            }

            $remaining = $maxAttempts - $attempts;
            return back()->withErrors(['code' => "Kode OTP tidak valid. Sisa percobaan: {$remaining}."]);
        }

        $remember = (bool) $request->session()->pull('2fa:remember', false);
        $user->resetTwoFactorCode();
        $request->session()->forget(['2fa:user:id', '2fa:attempts', '2fa:resends']);
        Auth::login($user, $remember);
        $request->session()->regenerate();
        $request->session()->put('last_activity', now()->timestamp);

        // Reset percobaan gagal setelah login sukses
        $user->forceFill(['failed_login_attempts' => 0])->save();

        if ($user->isSuperAdmin()) {
            return redirect()->route('superadmin.dashboard');
        }
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('pegawai.dashboard');
    }

    /**
     * Kirim ulang kode OTP Email saat login.
     */
    public function resend(Request $request)
    {
        $userId = $request->session()->get('2fa:user:id');
        if (!$userId) {
            return redirect()->route('login')->withErrors(['email' => 'Sesi verifikasi 2FA kedaluwarsa. Silakan login kembali.']);
        }

        $user = User::find($userId);
        if (!$user) {
            $request->session()->forget(['2fa:user:id', '2fa:attempts', '2fa:remember']);
            return redirect()->route('login');
        }

        $resends = (int) $request->session()->get('2fa:resends', 0);
        if ($resends >= 3) {
            return back()->withErrors(['code' => 'Batas pengiriman ulang kode OTP tercapai. Silakan login kembali untuk meminta kode baru.']);
        }

        $code = $user->generateTwoFactorCode();
        // Reset hitungan percobaan salah saat kode baru dikirim
        $request->session()->put('2fa:attempts', 0);
        $request->session()->put('2fa:resends', $resends + 1);

        try {
            Mail::to($user->email)->send(new TwoFactorOtpMail($code));
        } catch (\Throwable $e) {
            return back()->withErrors(['code' => 'Gagal mengirim ulang kode OTP. Silakan coba lagi.']);
        }

        return back()->with('success', 'Kode OTP baru telah dikirim ke email terdaftar Anda. Silakan cek inbox (atau folder spam).');
    }
}

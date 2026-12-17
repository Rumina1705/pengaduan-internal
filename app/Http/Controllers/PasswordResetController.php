<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password as PasswordRule;

class PasswordResetController extends Controller
{
    public function showForgot()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        if ($status === Password::RESET_LINK_SENT) {
            return back()->with('status', 'Jika email terdaftar, tautan reset password telah dikirim. Silakan cek inbox (atau folder spam).');
        }

        $message = $status === Password::RESET_THROTTLED
            ? 'Terlalu banyak permintaan. Silakan tunggu beberapa saat sebelum mencoba lagi.'
            : 'Jika email terdaftar, tautan reset password telah dikirim. Silakan cek inbox (atau folder spam).';

        // Jangan bocorkan apakah email terdaftar atau tidak
        if ($status === Password::RESET_THROTTLED) {
            return back()->withErrors(['email' => $message])->onlyInput('email');
        }

        return back()->with('status', $message);
    }

    public function showReset(Request $request, string $token)
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email'),
        ]);
    }

    public function reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'string',
                'confirmed',
                PasswordRule::min(8)->letters()->numbers()->symbols(),
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                    // Reset proteksi brute-force agar user bisa login setelah reset
                    'failed_login_attempts' => 0,
                    'is_blocked' => false,
                ])->save();

                event(new PasswordReset($user));
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()->route('login')->with('status', 'Password berhasil direset. Silakan login dengan password baru Anda.');
        }

        $message = match ($status) {
            Password::INVALID_TOKEN => 'Token reset password tidak valid atau sudah kedaluwarsa. Silakan minta tautan baru.',
            Password::INVALID_USER => 'Email tidak ditemukan.',
            default => 'Gagal mereset password. Silakan coba lagi.',
        };

        return back()->withErrors(['email' => $message])->withInput($request->only('email'));
    }
}

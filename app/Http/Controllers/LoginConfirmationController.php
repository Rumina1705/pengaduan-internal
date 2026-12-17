<?php

namespace App\Http\Controllers;

use App\Mail\TwoFactorOtpMail;
use App\Models\LoginConfirmationRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class LoginConfirmationController extends Controller
{
    public function wait(Request $request)
    {
        $confirmation = $this->confirmationFromSession($request);

        if (!$confirmation) {
            return redirect()->route('login')->withErrors([
                'email' => 'Sesi konfirmasi login tidak ditemukan atau sudah kedaluwarsa. Silakan login kembali.',
            ]);
        }

        // Jika status sudah confirmed, langsung redirect ke challenge OTP
        if ($confirmation->status === 'confirmed') {
            return redirect()->route('two-factor.challenge');
        }

        if (in_array($confirmation->status, ['denied', 'expired'], true) || $confirmation->isExpired()) {
            $request->session()->forget('login_confirm:id');
            $message = $confirmation->status === 'denied'
                ? 'Permintaan login ditolak. Jika ini bukan Anda, segera amankan akun Anda.'
                : 'Permintaan konfirmasi login sudah kedaluwarsa. Silakan login kembali.';
            return redirect()->route('login')->withErrors(['email' => $message]);
        }

        return view('auth.login-confirmation-wait', [
            'confirmation' => $confirmation,
            'email' => $confirmation->user?->email,
        ]);
    }

    public function status(Request $request)
    {
        $confirmation = $this->confirmationFromSession($request);

        if (!$confirmation) {
            return response()->json([
                'status' => 'missing',
                'redirect' => route('login'),
                'message' => 'Sesi konfirmasi tidak ditemukan. Silakan login kembali.',
            ], 404);
        }

        if ($confirmation->status === 'pending' && $confirmation->isExpired()) {
            $confirmation->update(['status' => 'expired']);
            $confirmation->refresh();
        }

        if ($confirmation->status === 'approved' && $confirmation->otp_sent_at) {
            $this->prepareTwoFactorSession($request, $confirmation);

            return response()->json([
                'status' => 'approved',
                'redirect' => route('two-factor.challenge'),
            ]);
        }

        if ($confirmation->status === 'denied') {
            $request->session()->forget('login_confirm:id');

            return response()->json([
                'status' => 'denied',
                'redirect' => route('login'),
                'message' => 'Permintaan login ditolak. Jika ini bukan Anda, segera amankan akun Anda.',
            ]);
        }

        if ($confirmation->status === 'expired') {
            $request->session()->forget('login_confirm:id');

            return response()->json([
                'status' => 'expired',
                'redirect' => route('login'),
                'message' => 'Permintaan konfirmasi login sudah kedaluwarsa. Silakan login kembali.',
            ]);
        }

        return response()->json([
            'status' => 'pending',
        ]);
    }

    /**
     * Endpoint GET: Dipanggil oleh tab login awal via polling setiap 3 detik.
     * Mengecek status token konfirmasi di Cache (berdasarkan token di session).
     */
    public function checkStatus(Request $request)
    {
        $token = $request->session()->get('login_token');

        if (!$token) {
            return response()->json(['status' => 'missing']);
        }

        $key = 'login_confirm_token_' . $token;
        $isConfirmed = Cache::has($key);

        if ($isConfirmed) {
            // Siapkan sesi 2FA di tab login awal agar /two-factor-challenge bisa diakses.
            $confirmation = $this->findByToken($token);
            if ($confirmation && $confirmation->user) {
                $this->prepareTwoFactorSession($request, $confirmation);
            }

            return response()->json(['status' => 'confirmed']);
        }

        return response()->json(['status' => 'pending']);
    }

    /**
     * Endpoint GET: Dipanggil ketika user klik "IYA, INI SAYA" dari email.
     * Menandai konfirmasi, generate & kirim OTP, lalu menampilkan pesan statis.
     * (Tanpa redirect / tanpa membuat sesi login di tab email ini.)
     */
    public function approve($token)
    {
        $hash = hash('sha256', $token);
        $confirmation = LoginConfirmationRequest::with('user')->where('token_hash', $hash)->first();

        if ($confirmation && $confirmation->status === 'pending' && !$confirmation->isExpired()) {
            $confirmation->forceFill([
                'status' => 'confirmed',
                'confirmed_at' => now(),
            ])->save();

            // Generate OTP dan kirim ke email user (wajib, agar tab login awal bisa lanjut ke OTP).
            $user = $confirmation->user;
            if ($user) {
                $code = $user->generateTwoFactorCode();
                try {
                    Mail::to($user->email)->send(new TwoFactorOtpMail($code));
                    $confirmation->forceFill(['otp_sent_at' => now()])->save();
                } catch (\Throwable $e) {
                    // Tetap tampilkan halaman sukses konfirmasi; user dapat minta kirim ulang OTP dari halaman challenge.
                }
            }

            // Simpan tanda konfirmasi di Cache agar tab login awal (polling) dapat mendeteksi.
            Cache::put('login_confirm_token_' . $token, true, 60);
        }

        return view('auth.confirm-email-success');
    }

    public function deny(Request $request, $token)
    {
        $confirmation = $this->findByToken($token);

        if (!$confirmation) {
            return $this->resultView('Link konfirmasi tidak valid atau sudah digunakan.', false);
        }

        if ($confirmation->status === 'denied') {
            return $this->resultView('Permintaan login ini sudah ditolak sebelumnya.', false);
        }

        if ($confirmation->status === 'approved') {
            return $this->resultView('Permintaan login ini sudah disetujui dan tidak dapat ditolak.', false);
        }

        if ($confirmation->status === 'expired' || $confirmation->isExpired()) {
            if ($confirmation->status === 'pending') {
                $confirmation->update(['status' => 'expired']);
            }
            return $this->resultView('Link konfirmasi sudah kedaluwarsa.', false);
        }

        $confirmation->forceFill([
            'status' => 'denied',
            'denied_at' => now(),
        ])->save();

        $user = $confirmation->user;
        if ($user) {
            $user->resetTwoFactorCode();
        }

        ActivityLogger::log('login_denied_by_user', 'Pengguna menolak permintaan login melalui email (aktivitas mencurigakan).', [
            'confirmation_id' => $confirmation->id,
            'ip_address' => request()->ip(),
        ], $user);

        return $this->resultView('Permintaan login telah ditolak. Jika ini bukan Anda, segera ganti password dan hubungi administrator.', false);
    }

    private function confirmationFromSession(Request $request): ?LoginConfirmationRequest
    {
        $id = $request->session()->get('login_confirm:id');
        if (!$id) {
            return null;
        }

        return LoginConfirmationRequest::with('user')->find($id);
    }

    private function findByToken(string $token)
    {
        $hash = hash('sha256', $token);

        return LoginConfirmationRequest::with('user')->where('token_hash', $hash)->first();
    }

    private function prepareTwoFactorSession(Request $request, LoginConfirmationRequest $confirmation): void
    {
        $request->session()->put('2fa:user:id', $confirmation->user_id);
        if (!$request->session()->has('2fa:attempts')) {
            $request->session()->put('2fa:attempts', 0);
        }
        $request->session()->put('2fa:remember', (bool) $confirmation->remember);
        $request->session()->forget('login_confirm:id');
        $request->session()->regenerate();
    }

    private function resultView(string $message, bool $success)
    {
        return view('auth.login-confirmation-result', [
            'message' => $message,
            'success' => $success,
        ]);
    }
}
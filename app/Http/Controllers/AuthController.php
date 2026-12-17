<?php

namespace App\Http\Controllers;

use App\Mail\LoginConfirmationMail;
use App\Models\LoginConfirmationRequest;
use App\Models\User;
use App\Services\ActivityLogger;
use App\Services\DeviceDetector;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        // Izinkan halaman login tetap dirender untuk tab lama yang terkunci
        // (single-tab security) meskipun sesi cookie masih terautentikasi di tab baru.
        // Akses normal saat sudah login tetap diarahkan ke dashboard.
        if (Auth::check() && ! $request->boolean('from_locked')) {
            $user = Auth::user();

            if ($user->isSuperAdmin()) {
                return redirect()->route('superadmin.dashboard');
            }
            if ($user->isAdmin()) {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->route('pegawai.dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $remember = $request->boolean('remember');

        $user = User::where('email', $credentials['email'])->first();

        // Bruteforce protection: akun yang sudah diblokir ditolak langsung
        if ($user && $user->is_blocked) {
            ActivityLogger::log('login_blocked', 'Percobaan login pada akun yang diblokir.', [
                'email' => $credentials['email'],
            ], $user);

            return back()->withErrors([
                'email' => 'Akun Anda telah diblokir karena 3 kali percobaan login gagal. Hubungi superadmin/administrator untuk membuka blokir.',
            ])->withInput($request->only('email', 'remember'));
        }

        if (Auth::attempt($credentials, $remember)) {
            // Kredensial benar: reset percobaan gagal, lalu wajid konfirmasi email
            $user = Auth::user();
            $user->forceFill(['failed_login_attempts' => 0])->save();

            Auth::logout();

            // Buat UUID Token unik untuk melacak konfirmasi antar tab
            $loginToken = Str::uuid()->toString();
            
            $device = DeviceDetector::detect($request->userAgent());

            $confirmation = LoginConfirmationRequest::create([
                'user_id' => $user->id,
                'token_hash' => hash('sha256', $loginToken),
                'status' => 'pending',
                'remember' => $remember,
                'ip_address' => $request->ip(),
                'user_agent' => substr((string) $request->userAgent(), 0, 1000),
                'device_type' => $device['device_type'],
                'browser' => $device['browser'],
                'platform' => $device['platform'],
                'expires_at' => now()->addMinutes(15),
            ]);

            // Simpan token di Session untuk polling di tab login awal
            $request->session()->put('login_token', $loginToken);

            // Simpan tanda di Cache untuk check-status (1 menit)
            Cache::put('login_confirm_token_' . $loginToken, true, 1/60);

            $approveUrl = route('login.confirm.approve', ['token' => $loginToken]);
            $denyUrl = route('login.confirm.deny', ['token' => $loginToken]);

            try {
                Mail::to($user->email)->send(new LoginConfirmationMail($user, $confirmation, $approveUrl, $denyUrl));
            } catch (\Throwable $e) {
                $confirmation->update(['status' => 'expired']);

                return back()->withErrors([
                    'email' => 'Gagal mengirim email konfirmasi keamanan. Silakan coba lagi atau hubungi administrator.',
                ])->withInput($request->only('email', 'remember'));
            }

            $request->session()->put('login_confirm:id', $confirmation->id);
            $request->session()->regenerate();

            ActivityLogger::log('login_confirmation_sent', 'Email konfirmasi keamanan login dikirim.', [
                'email' => $user->email,
                'ip_address' => $confirmation->ip_address,
                'device_type' => $confirmation->device_type,
                'browser' => $confirmation->browser,
                'platform' => $confirmation->platform,
            ], $user);

            return redirect()->route('login.confirm.wait')
                ->with('success', 'Kami telah mengirim email konfirmasi keamanan. Silakan cek email Anda untuk melanjutkan login.');
        }

        // Gagal login: tambah hitungan; blokir permanen pada percobaan ke-3
        if ($user) {
            $attempts = (int) $user->failed_login_attempts + 1;
            $updates = ['failed_login_attempts' => $attempts];
            $blocked = false;

            if ($attempts >= 3) {
                $updates['is_blocked'] = true;
                $blocked = true;
            }

            $user->forceFill($updates)->save();

            if ($blocked) {
                ActivityLogger::log('account_blocked', 'Akun diblokir otomatis setelah 3 kali percobaan login gagal.', [
                    'email' => $credentials['email'],
                    'attempts' => $attempts,
                ], $user);

                return back()->withErrors([
                    'email' => 'Email atau password salah. Akun Anda telah diblokir karena 3 kali percobaan login gagal. Hubungi superadmin/administrator untuk membuka blokir.',
                ])->withInput($request->only('email', 'remember'));
            }

            ActivityLogger::log('login_failed', 'Percobaan login gagal.', [
                'email' => $credentials['email'],
                'attempts' => $attempts,
            ], $user);

            $remaining = 3 - $attempts;
            return back()->withErrors([
                'email' => "Email atau password salah. Sisa percobaan: {$remaining}. Setelah 3 kali gagal akun akan diblokir.",
            ])->withInput($request->only('email', 'remember'));
        }

        ActivityLogger::log('login_failed', 'Percobaan login gagal (email tidak ditemukan).', [
            'email' => $credentials['email'],
        ], null);

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput($request->only('email', 'remember'));
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => [
                'required',
                'string',
                'confirmed',
                Password::min(8)->letters()->numbers()->symbols(),
            ],
            'terms' => 'accepted',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'password.min' => 'Password minimal 8 karakter.',
            'terms.accepted' => 'Anda harus menyetujui Ketentuan Layanan dan Syarat & Ketentuan untuk mendaftar.',
        ]);

        // Paksa role = pegawai (tidak bisa diisi dari form)
        $data['role'] = 'pegawai';
        $data['password'] = Hash::make($data['password']);

        User::create($data);

        return redirect()->route('login')
            ->with('status', 'Pendaftaran berhasil. Silakan login dengan akun Anda.');
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        if ($user) {
            ActivityLogger::log('logout', 'Pengguna logout.', [], $user);
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
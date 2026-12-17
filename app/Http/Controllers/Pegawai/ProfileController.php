<?php

namespace App\Http\Controllers\Pegawai;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit()
    {
        return view('pegawai.profile');
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'current_password' => 'nullable|required_with:new_password|string',
            'new_password' => [
                'nullable',
                'confirmed',
                Password::min(8)->letters()->numbers()->symbols(),
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.unique' => 'Email sudah digunakan pengguna lain.',
            'current_password.required_with' => 'Masukkan password lama untuk mengubah password.',
            'new_password.min' => 'Password baru minimal 8 karakter.',
            'new_password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'new_password' => 'Password baru harus minimal 8 karakter dan mengandung huruf, angka, serta simbol.',
        ]);

        // Cek password lama jika ingin ganti password
        $passwordChanged = false;
        if (!empty($data['new_password'])) {
            if (!Hash::check($data['current_password'], $user->password)) {
                return back()->withErrors(['current_password' => 'Password lama salah.']);
            }
            $user->password = Hash::make($data['new_password']);
            $passwordChanged = true;
        }

        $user->name = $data['name'];
        $user->email = $data['email'];
        $user->save();

        // Demi keamanan: jika password diganti, paksa logout agar login kembali
        // dengan password baru. Juga tandai sesi lain agar tidak bisa dipakai.
        if ($passwordChanged) {
            $user->remember_token = \Illuminate\Support\Str::random(60);
            $user->save();

            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->with('success', 'Password berhasil diubah. Silakan login kembali dengan password baru demi keamanan akun Anda.');
        }

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}

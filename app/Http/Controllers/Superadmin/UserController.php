<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;

class UserController extends Controller
{
    public function index()
    {
        $blockedUsers = User::where('is_blocked', true)->orderByDesc('updated_at')->get();
        $users = User::orderBy('name')->get();

        return view('superadmin.users.index', compact('blockedUsers', 'users'));
    }

    public function unblock(User $user): RedirectResponse
    {
        if (!$user->is_blocked) {
            return back()->with('success', 'Akun tidak dalam status terblokir.');
        }

        $user->forceFill([
            'is_blocked' => false,
            'failed_login_attempts' => 0,
        ])->save();

        ActivityLogger::log('user_unblocked', 'Superadmin membuka blokir akun pengguna.', [
            'target_user_id' => $user->id,
            'target_email' => $user->email,
        ]);

        return back()->with('success', 'Akun ' . $user->name . ' berhasil dibuka blokirnya.');
    }
}

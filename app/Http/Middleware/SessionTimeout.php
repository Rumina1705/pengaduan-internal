<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SessionTimeout
{
    /**
     * Auto-logout (session idle) setelah 1 menit tidak ada aktivitas.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $timeoutSeconds = 60; // 1 menit
            $lastActivity = $request->session()->get('last_activity');

            if ($lastActivity && (now()->timestamp - (int) $lastActivity) > $timeoutSeconds) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => 'Sesi Anda berakhir karena tidak ada aktivitas selama 1 menit. Silakan login kembali.']);
            }

            $request->session()->put('last_activity', now()->timestamp);
        }

        return $next($request);
    }
}

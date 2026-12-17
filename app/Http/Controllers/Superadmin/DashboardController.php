<?php

namespace App\Http\Controllers\Superadmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_logs' => ActivityLog::count(),
            'blocked_users' => User::where('is_blocked', true)->count(),
            'total_users' => User::count(),
            'today_logs' => ActivityLog::whereDate('created_at', today())->count(),
        ];

        $recentLogs = ActivityLog::with('user')->latest()->limit(10)->get();
        $blockedUsers = User::where('is_blocked', true)->latest()->limit(10)->get();

        return view('superadmin.dashboard', compact('stats', 'recentLogs', 'blockedUsers'));
    }
}

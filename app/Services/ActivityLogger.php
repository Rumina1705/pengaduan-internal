<?php

namespace App\Services;

use App\Models\ActivityLog;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Request;

class ActivityLogger
{
    public static function log(string $action, ?string $description = null, array $properties = [], $user = null): ?ActivityLog
    {
        try {
            $user = $user ?: Auth::user();

            return ActivityLog::create([
                'user_id' => $user?->id,
                'action' => $action,
                'description' => $description,
                'ip_address' => Request::ip(),
                'user_agent' => substr((string) Request::userAgent(), 0, 255),
                'url' => substr((string) Request::fullUrl(), 0, 255),
                'properties' => $properties ?: null,
            ]);
        } catch (\Throwable $e) {
            // Logging tidak boleh menggaggu alur utama aplikasi.
            return null;
        }
    }
}

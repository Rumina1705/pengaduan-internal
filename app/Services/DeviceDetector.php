<?php

namespace App\Services;

class DeviceDetector
{
    public static function detect(?string $userAgent): array
    {
        $ua = (string) $userAgent;

        return [
            'device_type' => self::deviceType($ua),
            'browser' => self::browser($ua),
            'platform' => self::platform($ua),
        ];
    }

    private static function deviceType(string $ua): string
    {
        $uaLower = strtolower($ua);

        if (preg_match('/tablet|ipad|playbook|silk/i', $ua)) {
            return 'Tablet';
        }
        if (preg_match('/mobile|iphone|ipod|android.*mobile|windows phone|blackberry|opera mini/i', $ua)) {
            return 'Mobile';
        }
        if ($ua !== '') {
            return 'Desktop';
        }

        return 'Tidak diketahui';
    }

    private static function browser(string $ua): string
    {
        $patterns = [
            'Microsoft Edge' => '/Edg\/[\d\.]+/i',
            'Opera' => '/OPR\/[\d\.]+|Opera\/[\d\.]+/i',
            'Chrome' => '/Chrome\/[\d\.]+/i',
            'Firefox' => '/Firefox\/[\d\.]+/i',
            'Safari' => '/Safari\/[\d\.]+/i',
        ];

        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $ua, $m)) {
                if ($name === 'Safari' && preg_match('/Chrome|Chromium|Edg|OPR/i', $ua)) {
                    continue;
                }
                $version = preg_replace('/^[^\/]+\//', '', $m[0]);
                return $name . ' ' . $version;
            }
        }

        return $ua !== '' ? 'Browser tidak dikenal' : 'Tidak diketahui';
    }

    private static function platform(string $ua): string
    {
        $patterns = [
            'Windows 11/10' => '/Windows NT 10\.0/i',
            'Windows 8.1' => '/Windows NT 6\.3/i',
            'Windows 8' => '/Windows NT 6\.2/i',
            'Windows 7' => '/Windows NT 6\.1/i',
            'Android' => '/Android [\d\.]+/i',
            'iOS' => '/iPhone OS [\d_]+|iPad; CPU OS [\d_]+/i',
            'macOS' => '/Mac OS X [\d_]+/i',
            'Linux' => '/Linux/i',
        ];

        foreach ($patterns as $name => $pattern) {
            if (preg_match($pattern, $ua, $m)) {
                $value = $m[0];
                $value = str_replace('_', '.', $value);
                if ($name === 'Windows 11/10') {
                    return 'Windows 10/11';
                }
                if (in_array($name, ['Android', 'iOS', 'macOS'], true)) {
                    return $name . ' ' . preg_replace('/^[^\d]+/', '', $value);
                }
                return $name;
            }
        }

        return $ua !== '' ? 'OS tidak dikenal' : 'Tidak diketahui';
    }
}
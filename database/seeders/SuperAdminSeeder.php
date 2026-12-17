<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $superadmin = User::where('role', 'superadmin')->first();

        $data = [
            'name' => 'Super Administrator',
            'email' => 'optimisticlia@gmail.com',
            'password' => Hash::make('superadmin12345'),
            'role' => 'superadmin',
            'failed_login_attempts' => 0,
            'is_blocked' => false,
        ];

        if ($superadmin) {
            $superadmin->forceFill($data)->save();
        } else {
            User::create($data);
        }
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'admin')->first();

        $data = [
            'name' => 'Administrator',
            'email' => 'ruminaauliaazzahra17@gmail.com',
            'password' => Hash::make('admin12345'),
            'role' => 'admin',
            'failed_login_attempts' => 0,
            'is_blocked' => false,
        ];

        if ($admin) {
            $admin->forceFill($data)->save();
        } else {
            User::create($data);
        }
    }
}
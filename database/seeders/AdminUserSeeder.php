<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (!$email || !$password || strlen($password) < 12) {
            throw new RuntimeException('Set ADMIN_EMAIL and an ADMIN_PASSWORD of at least 12 characters in .env before running this seeder.');
        }

        AdminUser::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Website Administrator'),
                'password' => Hash::make($password),
                'role' => 'super_admin',
                'permissions' => ['*'],
                'is_active' => true,
            ]
        );
    }
}

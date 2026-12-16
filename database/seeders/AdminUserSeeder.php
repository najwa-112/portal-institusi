<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    /**
     * Seed the initial admin account from environment configuration.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (empty($email) || empty($password)) {
            throw new RuntimeException(
                'Seeding admin dibatalkan: ADMIN_EMAIL dan ADMIN_PASSWORD wajib diisi di file .env.'
            );
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Administrator Poliban',
                'role' => 'admin',
                'is_active' => true,
                'password' => Hash::make($password),
                'email_verified_at' => now(),
            ]
        );
    }
}

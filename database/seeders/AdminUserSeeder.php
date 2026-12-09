<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $config = config('petadiri.initial_admin');
        $email = $config['email'] ?? null;
        $password = $config['password'] ?? null;

        if (empty($email) || empty($password)) {
            $this->command?->warn('ADMIN_EMAIL atau ADMIN_PASSWORD belum diatur di .env. Akun admin awal dilewati.');

            return;
        }

        $phone = User::normalizePhone((string) ($config['phone'] ?? '081234567890'));

        User::query()->updateOrCreate(
            ['email' => strtolower(trim((string) $email))],
            [
                'name' => trim((string) ($config['name'] ?? 'Administrator TipeKamu')),
                'phone' => $phone,
                'password' => Hash::make((string) $password),
                'role' => User::ROLE_ADMIN,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );
    }
}

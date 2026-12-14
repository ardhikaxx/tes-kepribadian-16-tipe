<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $targetEmail = 'admin.tipekamu@gmail.com';
        $payload = [
            'name' => 'Admin TipeKamu',
            'email' => $targetEmail,
            'phone' => User::normalizePhone('081234567890'),
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'is_active' => true,
            'email_verified_at' => now(),
        ];

        $existingTarget = User::query()->where('email', $targetEmail)->first();

        if ($existingTarget) {
            $existingTarget->update($payload);

            return;
        }

        $legacyAdmin = User::query()
            ->whereIn('email', ['admin@gmail.com', 'admin@petadiri.id'])
            ->where('role', User::ROLE_ADMIN)
            ->first();

        if ($legacyAdmin) {
            $legacyAdmin->update($payload);

            return;
        }

        User::query()->create($payload);
    }
}

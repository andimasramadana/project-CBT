<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $password = config('hotel.admin.password');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Set ADMIN_PASSWORD in the environment before seeding the administrator account.');
        }

        $email = config('hotel.admin.email');
        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser && ! $existingUser->isAdmin()) {
            throw new RuntimeException('ADMIN_EMAIL is already assigned to a non-admin account.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => 'Wikrama Hotel Admin',
                'password' => $password,
                'role' => User::ROLE_ADMIN,
            ],
        );
    }
}

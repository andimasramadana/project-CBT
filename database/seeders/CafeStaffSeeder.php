<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class CafeStaffSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $password = config('hotel.cafe_staff.password');

        if (! is_string($password) || $password === '') {
            throw new RuntimeException('Set CAFE_STAFF_PASSWORD in the environment before seeding the cafe staff account.');
        }

        $email = config('hotel.cafe_staff.email');
        $existingUser = User::query()->where('email', $email)->first();

        if ($existingUser && ! $existingUser->isCafeStaff()) {
            throw new RuntimeException('CAFE_STAFF_EMAIL is already assigned to a non-cafe account.');
        }

        User::query()->updateOrCreate(
            ['email' => $email],
            [
                'name' => config('hotel.cafe_staff.name'),
                'password' => $password,
                'role' => User::ROLE_CAFE_STAFF,
            ],
        );
    }
}

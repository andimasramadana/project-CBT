<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RoomTypeSeeder::class,
            AmenitySeeder::class,
            RoomSeeder::class,
            MenuCategorySeeder::class,
            MenuItemSeeder::class,
            HotelSettingSeeder::class,
            AdminUserSeeder::class,
            CafeStaffSeeder::class,
        ]);
    }
}

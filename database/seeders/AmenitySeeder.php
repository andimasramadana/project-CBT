<?php

namespace Database\Seeders;

use App\Models\Amenity;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class AmenitySeeder extends Seeder
{
    public function run(): void
    {
        $amenitiesByRoom = [
            'deluxe-king-room' => ['AC', 'Smart TV 43"', 'Wi-Fi Cepat', 'Shower Air Panas'],
            'superior-twin-room' => ['AC', 'TV Kabel', 'Wi-Fi Cepat', 'Amenities Mandi'],
            'family-suite' => ['AC x2', 'Smart TV 55"', 'Bathtub', 'Sofa Keluarga', 'Balkon'],
        ];

        foreach ($amenitiesByRoom as $slug => $names) {
            $roomType = RoomType::query()->where('slug', $slug)->firstOrFail();
            $ids = collect($names)->map(function (string $name): int {
                return Amenity::query()->firstOrCreate(['name' => $name])->id;
            });

            $roomType->amenities()->sync($ids);
        }
    }
}

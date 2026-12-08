<?php

namespace Database\Seeders;

use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomTypeSeeder extends Seeder
{
    public function run(): void
    {
        $rooms = [
            [
                'slug' => 'deluxe-king-room',
                'name' => 'Deluxe King Room',
                'type' => 'Kamar Hotel',
                'price' => 726188,
                'original_price' => 1440000,
                'image' => 'https://i.pinimg.com/1200x/c5/7b/3c/c57b3cd14908c90fe35547fa051b9982.jpg',
                'bed' => '1 King Bed',
                'capacity' => 2,
                'size' => 32,
                'rating_score' => 8.7,
                'rating_word' => 'Luar Biasa',
                'reviews' => 1088,
                'distance' => '1.2 km dari pusat kota',
                'description' => 'Kamar Deluxe kami menawarkan kenyamanan modern dengan sentuhan elegan.',
                'amenities' => ['AC', 'Smart TV 43"', 'Wi-Fi Cepat', 'Shower Air Panas'],
            ],
            [
                'slug' => 'superior-twin-room',
                'name' => 'Superior Twin Room',
                'type' => 'Kamar Standar',
                'price' => 315360,
                'original_price' => 1314000,
                'image' => 'https://i.pinimg.com/1200x/e4/96/8d/e4968daeadbf214f26ffd1a8cb05b7bd.jpg',
                'bed' => '2 Single Bed',
                'capacity' => 2,
                'size' => 28,
                'rating_score' => 7.2,
                'rating_word' => 'Baik',
                'reviews' => 99,
                'distance' => '5.9 km dari pusat kota',
                'description' => 'Pilihan cerdas untuk rekan perjalanan. Menawarkan dua tempat tidur single yang nyaman.',
                'amenities' => ['AC', 'TV Kabel', 'Wi-Fi Cepat', 'Amenities Mandi'],
            ],
            [
                'slug' => 'family-suite',
                'name' => 'Family Suite',
                'type' => 'Suite Keluarga',
                'price' => 513000,
                'original_price' => 1140000,
                'image' => 'https://i.pinimg.com/1200x/b5/89/eb/b589eb78bb2cb68b2087c3596006d0b2.jpg',
                'bed' => '1 King & 1 Bunk Bed',
                'capacity' => 4,
                'size' => 54,
                'rating_score' => 9.0,
                'rating_word' => 'Istimewa',
                'reviews' => 689,
                'distance' => '1.3 km dari pusat kota',
                'description' => 'Kamar terluas kami yang dirancang khusus untuk keluarga.',
                'amenities' => ['AC x2', 'Smart TV 55"', 'Bathtub', 'Sofa Keluarga', 'Balkon'],
            ],
        ];

        foreach ($rooms as $index => $room) {
            unset($room['amenities']);

            RoomType::query()->updateOrCreate(
                ['slug' => $room['slug']],
                [...$room, 'is_featured' => true, 'is_active' => true, 'sort_order' => $index],
            );
        }
    }
}

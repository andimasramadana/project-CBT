<?php

namespace Database\Seeders;

use App\Models\Room;
use App\Models\RoomType;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'deluxe-king-room' => ['101', '102'],
            'superior-twin-room' => ['201', '202'],
            'family-suite' => ['301', '302'],
        ] as $slug => $numbers) {
            $roomType = RoomType::query()->where('slug', $slug)->firstOrFail();

            foreach ($numbers as $number) {
                Room::query()->updateOrCreate(
                    ['room_number' => $number],
                    ['room_type_id' => $roomType->id, 'status' => 'available'],
                );
            }
        }
    }
}

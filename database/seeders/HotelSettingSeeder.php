<?php

namespace Database\Seeders;

use App\Models\HotelSetting;
use Illuminate\Database\Seeder;

class HotelSettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'name' => 'Wikrama Hotel Bogor',
            'address' => 'Jalan Raya Wangun, Kelurahan Sindangsari, Kecamatan Bogor Timur, Kota Bogor',
            'phone' => '+62857 7201 3534',
            'email' => 'reservasi@wikrama.sch.id',
            'reception_hours' => 'Buka 24 jam setiap hari',
        ] as $key => $value) {
            HotelSetting::query()->updateOrCreate(['key' => $key], ['value' => $value]);
        }
    }
}

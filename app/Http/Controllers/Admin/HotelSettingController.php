<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HotelSetting;
use Illuminate\Http\Request;

class HotelSettingController extends Controller
{
    private const DEFAULTS = [
        'name' => 'Wikrama Hotel Bogor',
        'address' => 'Jalan Raya Wangun, Kelurahan Sindangsari, Kecamatan Bogor Timur, Kota Bogor',
        'phone' => '+62857 7201 3534',
        'email' => 'reservasi@wikrama.sch.id',
        'reception_hours' => 'Buka 24 jam setiap hari',
    ];

    public function edit()
    {
        $settings = HotelSetting::query()
            ->whereIn('key', array_keys(self::DEFAULTS))
            ->pluck('value', 'key')
            ->all();

        return view('admin.settings.edit', [
            'settings' => array_merge(self::DEFAULTS, $settings),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'settings' => ['required', 'array'],
            'settings.name' => ['required', 'string', 'max:150'],
            'settings.address' => ['required', 'string', 'max:500'],
            'settings.phone' => ['required', 'string', 'max:40'],
            'settings.email' => ['required', 'email', 'max:150'],
            'settings.reception_hours' => ['required', 'string', 'max:150'],
        ]);

        foreach (array_keys(self::DEFAULTS) as $key) {
            HotelSetting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $validated['settings'][$key]],
            );
        }

        return to_route('admin.settings.edit')->with('status', 'Pengaturan hotel berhasil diperbarui.');
    }
}

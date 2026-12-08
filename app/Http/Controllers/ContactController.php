<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreContactMessageRequest;
use App\Models\ContactMessage;
use App\Models\HotelSetting;

class ContactController extends Controller
{
    public function index()
    {
        return view('pages.contact', [
            'settings' => HotelSetting::query()->pluck('value', 'key'),
        ]);
    }

    public function store(StoreContactMessageRequest $request)
    {
        ContactMessage::query()->create($request->validated());

        return to_route('contact')->with('status', 'Terima kasih! Tim kami akan menghubungi Anda.');
    }
}

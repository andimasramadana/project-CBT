<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Guest;

class GuestController extends Controller
{
    public function index()
    {
        $guests = Guest::query()->withCount('reservations')->latest()->paginate(25);

        return view('admin.guests.index', compact('guests'));
    }
}

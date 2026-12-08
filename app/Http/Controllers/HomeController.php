<?php

namespace App\Http\Controllers;

use App\Models\RoomType;

class HomeController extends Controller
{
    public function index()
    {
        $rooms = RoomType::query()
            ->where('is_active', true)
            ->where('is_featured', true)
            ->with('amenities')
            ->orderBy('sort_order')
            ->get();

        return view('pages.home', compact('rooms'));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\RoomType;

class FavoriteController extends Controller
{
    public function index()
    {
        $favoriteIds = collect(session('favorites', []))
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->values();

        $rooms = RoomType::query()
            ->whereIn('id', $favoriteIds)
            ->where('is_active', true)
            ->with('amenities')
            ->get()
            ->sortBy(fn (RoomType $room): int => $favoriteIds->search($room->id))
            ->values();

        return view('pages.favorites.index', compact('rooms'));
    }

    public function store(RoomType $roomType)
    {
        $favorites = collect(session('favorites', []))
            ->map(fn ($id): int => (int) $id)
            ->push($roomType->id)
            ->unique()
            ->values()
            ->all();

        session(['favorites' => $favorites]);

        return back()->with('status', 'Kamar ditambahkan ke daftar favorit.');
    }

    public function destroy(RoomType $roomType)
    {
        $favorites = collect(session('favorites', []))
            ->map(fn ($id): int => (int) $id)
            ->reject(fn (int $id): bool => $id === $roomType->id)
            ->values()
            ->all();

        session(['favorites' => $favorites]);

        return back()->with('status', 'Kamar dihapus dari daftar favorit.');
    }
}

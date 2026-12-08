<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRoomRequest;
use App\Models\Room;
use App\Models\RoomType;

class RoomController extends Controller
{
    public function index()
    {
        $rooms = Room::query()->with('roomType')->orderBy('room_number')->paginate(20);

        return view('admin.rooms.index', compact('rooms'));
    }

    public function create()
    {
        return view('admin.rooms.form', [
            'room' => new Room(['status' => 'available']),
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
        ]);
    }

    public function store(StoreRoomRequest $request)
    {
        Room::query()->create($request->validated());

        return to_route('admin.rooms.index')->with('status', 'Unit kamar berhasil ditambahkan.');
    }

    public function edit(Room $room)
    {
        return view('admin.rooms.form', [
            'room' => $room,
            'roomTypes' => RoomType::query()->orderBy('name')->get(),
        ]);
    }

    public function update(StoreRoomRequest $request, Room $room)
    {
        $room->update($request->validated());

        return to_route('admin.rooms.index')->with('status', 'Unit kamar berhasil diperbarui.');
    }

    public function destroy(Room $room)
    {
        if ($room->reservationItems()->exists()) {
            return back()->withErrors(['room' => 'Unit yang memiliki riwayat reservasi tidak dapat dihapus.']);
        }

        $room->delete();

        return to_route('admin.rooms.index')->with('status', 'Unit kamar berhasil dihapus.');
    }
}

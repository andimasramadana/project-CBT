<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CafeOrder;
use App\Models\ContactMessage;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\Room;
use App\Models\RoomType;

class DashboardController extends Controller
{
    public function index()
    {
        return view('admin.dashboard', [
            'counts' => [
                'room_types' => RoomType::query()->count(),
                'rooms' => Room::query()->count(),
                'reservations' => Reservation::query()->count(),
                'pending_payments' => Payment::query()->where('status', 'pending')->count(),
                'cafe_orders' => CafeOrder::query()->count(),
                'unread_messages' => ContactMessage::query()->whereNull('read_at')->count(),
            ],
            'reservations' => Reservation::query()->with(['guest', 'items'])->latest()->limit(8)->get(),
            'cafeOrders' => CafeOrder::query()->with('items')->latest()->limit(8)->get(),
            'messages' => ContactMessage::query()->latest()->limit(8)->get(),
        ]);
    }
}

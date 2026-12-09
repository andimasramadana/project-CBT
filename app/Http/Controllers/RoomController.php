<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate([
            'check_in' => ['nullable', 'date', 'after_or_equal:today'],
            'check_out' => ['nullable', 'date', 'after:check_in'],
            'guests' => ['nullable', 'integer', 'min:1', 'max:16'],
        ]);

        $rooms = RoomType::query()
            ->where('is_active', true)
            ->with(['amenities', 'images'])
            ->when(isset($filters['guests']), fn (Builder $query) => $query->where('capacity', '>=', $filters['guests']))
            ->when(isset($filters['check_in'], $filters['check_out']), function (Builder $query) use ($filters): void {
                $query->whereHas('rooms', function (Builder $roomQuery) use ($filters): void {
                    $roomQuery->where('status', 'available')
                        ->whereDoesntHave('reservationItems', function (Builder $itemQuery) use ($filters): void {
                            $itemQuery->whereHas('reservation', function (Builder $reservationQuery) use ($filters): void {
                                $reservationQuery
                                    ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                                    ->where('check_in', '<', $filters['check_out'])
                                    ->where('check_out', '>', $filters['check_in']);
                            });
                        });
                });
            })
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.rooms.index', compact('rooms', 'filters'));
    }

    public function show(Request $request, RoomType $roomType): View
    {
        abort_unless($roomType->is_active, 404);
        $roomType->load(['amenities', 'images']);
        $reviews = $roomType->reviews()
            ->where('is_approved', true)
            ->with('guest')
            ->latest()
            ->get();
        $reviewableReservations = collect();

        if ($request->user()?->role === User::ROLE_GUEST) {
            $reviewableReservations = Reservation::query()
                ->where('user_id', $request->user()->getKey())
                ->where('status', 'completed')
                ->whereHas('items', fn (Builder $query) => $query->where('room_type_id', $roomType->getKey()))
                ->whereDoesntHave('review')
                ->latest()
                ->get();
        }

        return view('pages.rooms.show', [
            'room' => $roomType,
            'reviews' => $reviews,
            'reviewableReservations' => $reviewableReservations,
        ]);
    }
}

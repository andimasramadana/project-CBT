<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewRequest;
use App\Models\Reservation;
use App\Models\Review;
use App\Models\RoomType;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PublicReviewController extends Controller
{
    public function store(
        StoreReviewRequest $request,
        RoomType $roomType,
    ): RedirectResponse {
        abort_unless($roomType->is_active, 404);

        $data = $request->validated();
        $reservation = Reservation::query()
            ->whereKey($data['reservation_id'])
            ->where('user_id', $request->user()->getKey())
            ->where('status', 'completed')
            ->whereHas('items', fn ($query) => $query->where('room_type_id', $roomType->getKey()))
            ->whereDoesntHave('review')
            ->with('guest')
            ->first();

        if (! $reservation) {
            throw ValidationException::withMessages([
                'reservation_id' => 'Pilih booking selesai yang belum pernah diberi ulasan untuk tipe kamar ini.',
            ]);
        }

        DB::transaction(function () use ($data, $reservation, $roomType): void {
            Review::query()->create([
                'reservation_id' => $reservation->getKey(),
                'room_type_id' => $roomType->getKey(),
                'guest_id' => $reservation->guest_id,
                'rating' => $data['rating'],
                'comment' => $data['comment'],
                'is_approved' => false,
            ]);
        });

        return to_route('rooms.show', $roomType)
            ->with('status', 'Terima kasih. Ulasan Anda menunggu persetujuan admin.');
    }
}

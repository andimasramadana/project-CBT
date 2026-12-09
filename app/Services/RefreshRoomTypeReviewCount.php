<?php

namespace App\Services;

use App\Models\Review;
use App\Models\RoomType;

class RefreshRoomTypeReviewCount
{
    public function refresh(?RoomType $roomType): void
    {
        if (! $roomType) {
            return;
        }

        $reviewCount = Review::query()
            ->where('room_type_id', $roomType->getKey())
            ->where('is_approved', true)
            ->count();

        $roomType->update([
            'reviews' => $reviewCount,
        ]);
    }
}

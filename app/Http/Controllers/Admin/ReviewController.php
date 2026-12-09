<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Services\RefreshRoomTypeReviewCount;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::query()
            ->with(['guest', 'roomType'])
            ->latest()
            ->paginate(25);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function update(Request $request, Review $review, RefreshRoomTypeReviewCount $refreshRoomTypeReviewCount): RedirectResponse
    {
        $validated = $request->validate([
            'is_approved' => ['required', 'boolean'],
        ]);

        $review->update(['is_approved' => $validated['is_approved']]);
        $refreshRoomTypeReviewCount->refresh($review->roomType);

        return to_route('admin.reviews.index')->with('status', 'Status ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review, RefreshRoomTypeReviewCount $refreshRoomTypeReviewCount): RedirectResponse
    {
        $roomType = $review->roomType;
        $review->delete();
        $refreshRoomTypeReviewCount->refresh($roomType);

        return to_route('admin.reviews.index')->with('status', 'Ulasan dihapus.');
    }
}

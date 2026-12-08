<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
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

    public function update(Request $request, Review $review)
    {
        $validated = $request->validate([
            'is_approved' => ['required', 'boolean'],
        ]);

        $review->update(['is_approved' => $validated['is_approved']]);

        return to_route('admin.reviews.index')->with('status', 'Status ulasan berhasil diperbarui.');
    }

    public function destroy(Review $review)
    {
        $review->delete();

        return to_route('admin.reviews.index')->with('status', 'Ulasan dihapus.');
    }
}

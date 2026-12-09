<?php

namespace App\Http\Controllers;

use App\Models\CafeOrder;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderHistoryController extends Controller
{
    public function index(Request $request): View
    {
        $reservationIds = collect($request->session()->get('reservation_history', []))
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->all();
        $cafeOrderIds = collect($request->session()->get('cafe_order_history', []))
            ->map(fn ($id): int => (int) $id)
            ->unique()
            ->all();

        $reservationQuery = Reservation::query();

        if ($request->user()) {
            $reservationQuery->where('user_id', $request->user()->getKey());
        } else {
            $reservationQuery->whereIn('id', $reservationIds);
        }

        $reservations = $reservationQuery
            ->with(['items.room', 'payments'])
            ->latest()
            ->get();
        $cafeOrderQuery = CafeOrder::query();

        if ($request->user()) {
            $userId = $request->user()->getKey();
            $cafeOrderQuery->where(function (Builder $query) use ($userId): void {
                $query->where('user_id', $userId)
                    ->orWhereHas('reservation', fn (Builder $reservationQuery) => $reservationQuery->where('user_id', $userId));
            });
        } else {
            $cafeOrderQuery->whereIn('id', $cafeOrderIds);
        }

        $cafeOrders = $cafeOrderQuery
            ->with('items')
            ->latest()
            ->get();

        return view('pages.orders.index', compact('reservations', 'cafeOrders'));
    }
}

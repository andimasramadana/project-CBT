<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCafeOrderRequest;
use App\Models\CafeOrder;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\Reservation;
use App\Services\MidtransService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Throwable;

class CafeController extends Controller
{
    public function index(Request $request, MidtransService $midtrans): View
    {
        $categories = MenuCategory::query()
            ->where('is_active', true)
            ->with(['items' => fn ($query) => $query->where('is_available', true)])
            ->orderBy('sort_order')
            ->get();

        $orderReference = session('order_reference');
        $activeOrder = $orderReference
            ? CafeOrder::query()->with('items')->find($orderReference)
            : null;
        $reservationIds = $request->session()->get('reservation_history', []);
        $reservationQuery = Reservation::query();

        if ($request->user()) {
            $reservationQuery->where(function (Builder $query) use ($request, $reservationIds): void {
                $query->where('user_id', $request->user()->getKey());

                if ($reservationIds !== []) {
                    $query->orWhere(function (Builder $guestQuery) use ($reservationIds): void {
                        $guestQuery->whereNull('user_id')->whereIn('id', $reservationIds);
                    });
                }
            });
        } else {
            $reservationQuery->whereIn('id', $reservationIds);
        }

        $reservations = $reservationQuery
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with(['guest', 'items.room'])
            ->latest()
            ->get();

        return view('pages.cafe.index', [
            'categories' => $categories,
            'orderReference' => $orderReference,
            'activeOrder' => $activeOrder,
            'reservations' => $reservations,
            'midtransEnabled' => $midtrans->enabled(),
            'midtransClientKey' => config('services.midtrans.client_key'),
            'snapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    public function store(StoreCafeOrderRequest $request, MidtransService $midtrans): RedirectResponse
    {
        $data = $request->validated();

        $reservationIds = $request->session()->get('reservation_history', []);
        $reservationQuery = Reservation::query()->whereKey($data['reservation_id']);

        if ($request->user()) {
            $reservationQuery->where(function (Builder $query) use ($request, $reservationIds): void {
                $query->where('user_id', $request->user()->getKey());

                if ($reservationIds !== []) {
                    $query->orWhere(function (Builder $guestQuery) use ($reservationIds): void {
                        $guestQuery->whereNull('user_id')->whereIn('id', $reservationIds);
                    });
                }
            });
        } else {
            $reservationQuery->whereIn('id', $reservationIds);
        }

        $reservation = $reservationQuery
            ->whereIn('status', ['confirmed', 'checked_in'])
            ->with(['guest', 'items.room'])
            ->first();
        $room = $reservation?->items->first()?->room;

        if (! $reservation || ! $room) {
            throw ValidationException::withMessages([
                'reservation_id' => 'Pilih booking kamar aktif yang terdaftar di riwayat Anda.',
            ]);
        }

        $userId = $request->user()?->getKey();
        $order = DB::transaction(function () use ($data, $reservation, $room, $userId): CafeOrder {
            $quantities = collect($data['items'])->keyBy('menu_item_id');
            $menuItems = MenuItem::query()
                ->whereIn('id', $quantities->keys())
                ->where('is_available', true)
                ->get()
                ->keyBy('id');

            if ($menuItems->count() !== $quantities->count()) {
                throw ValidationException::withMessages([
                    'items' => 'Salah satu menu sudah tidak tersedia. Perbarui keranjang Anda.',
                ]);
            }

            $total = $menuItems->sum(
                fn (MenuItem $menuItem): float => (float) $menuItem->price * (int) $quantities->get($menuItem->id)['quantity']
            );

            $order = CafeOrder::query()->create([
                'reservation_id' => $reservation->getKey(),
                'user_id' => $userId,
                'guest_name' => $reservation->guest->name,
                'room_number' => $room->room_number,
                'total_amount' => $total,
                'payment_method' => $data['payment_method'],
                'payment_status' => 'pending',
                'status' => 'pending',
            ]);

            foreach ($menuItems as $menuItem) {
                $quantity = (int) $quantities->get($menuItem->id)['quantity'];
                $unitPrice = (float) $menuItem->price;

                $order->items()->create([
                    'menu_item_id' => $menuItem->id,
                    'item_name' => $menuItem->name,
                    'unit_price' => $unitPrice,
                    'quantity' => $quantity,
                    'subtotal' => $unitPrice * $quantity,
                ]);
            }

            return $order;
        });

        $orderHistory = collect($request->session()->get('cafe_order_history', []))
            ->push($order->getKey())
            ->unique()
            ->take(-50)
            ->values()
            ->all();
        $request->session()->put('cafe_order_history', $orderHistory);

        $redirect = to_route('cafe.index')->with('order_reference', $order->getKey());

        if ($midtrans->enabled()) {
            try {
                $midtrans->createSnapForCafeOrder($order);
                $redirect->with('open_cafe_snap', true);
            } catch (Throwable $exception) {
                Log::warning('Midtrans snap token creation failed after cafe order', [
                    'cafe_order_id' => $order->id,
                    'error' => $exception->getMessage(),
                ]);
                $redirect->with('payment_error', 'Gateway pembayaran belum siap otomatis. Klik "Bayar Pesanan" untuk mencoba lagi.');
            }
        }

        return $redirect;
    }
}

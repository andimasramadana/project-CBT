<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCafeOrderRequest;
use App\Models\CafeOrder;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Services\MidtransService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class CafeController extends Controller
{
    public function index(MidtransService $midtrans)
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

        return view('pages.cafe.index', [
            'categories' => $categories,
            'orderReference' => $orderReference,
            'activeOrder' => $activeOrder,
            'midtransEnabled' => $midtrans->enabled(),
            'midtransClientKey' => config('services.midtrans.client_key'),
            'snapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }

    public function store(StoreCafeOrderRequest $request, MidtransService $midtrans)
    {
        $data = $request->validated();

        $order = DB::transaction(function () use ($data): CafeOrder {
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
                'guest_name' => $data['guest_name'],
                'room_number' => strtoupper($data['room_number']),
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

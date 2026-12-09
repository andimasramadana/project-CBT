<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReservationRequest;
use App\Models\Guest;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\ReservationItem;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use App\Services\MidtransService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        $rooms = RoomType::query()->where('is_active', true)->orderBy('sort_order')->get();

        return view('pages.booking.index', [
            'rooms' => $rooms,
            'selectedRoomId' => $request->query('room'),
        ]);
    }

    public function store(StoreReservationRequest $request, MidtransService $midtrans)
    {
        $data = $request->validated();
        $userId = $request->user()?->role === User::ROLE_GUEST
            ? $request->user()->getKey()
            : null;

        $reservation = DB::transaction(function () use ($data, $userId): Reservation {
            $roomType = RoomType::query()
                ->whereKey($data['room_type_id'])
                ->where('is_active', true)
                ->lockForUpdate()
                ->firstOrFail();

            if ($data['guest_count'] > $roomType->capacity) {
                throw ValidationException::withMessages([
                    'guest_count' => 'Jumlah tamu melebihi kapasitas kamar yang dipilih.',
                ]);
            }

            $room = Room::query()
                ->where('room_type_id', $roomType->id)
                ->where('status', 'available')
                ->whereDoesntHave('reservationItems', function (Builder $itemQuery) use ($data): void {
                    $itemQuery->whereHas('reservation', function (Builder $reservationQuery) use ($data): void {
                        $reservationQuery
                            ->whereIn('status', ['pending', 'confirmed', 'checked_in'])
                            ->where('check_in', '<', $data['check_out'])
                            ->where('check_out', '>', $data['check_in']);
                    });
                })
                ->withCount('reservationItems')
                ->orderBy('reservation_items_count')
                ->orderBy('room_number')
                ->lockForUpdate()
                ->first();

            if (! $room) {
                throw ValidationException::withMessages([
                    'room_type_id' => 'Tidak ada unit kamar yang tersedia pada tanggal tersebut.',
                ]);
            }

            $guest = Guest::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'phone' => $data['phone'],
            ]);

            $nights = (int) Carbon::parse($data['check_in'])->diffInDays(Carbon::parse($data['check_out']));
            $subtotal = (float) $roomType->price * $nights;
            $bookingCode = 'WKR-'.Str::upper(Str::random(12));

            while (Reservation::query()->where('booking_code', $bookingCode)->exists()) {
                $bookingCode = 'WKR-'.Str::upper(Str::random(12));
            }

            $reservation = Reservation::query()->create([
                'guest_id' => $guest->id,
                'user_id' => $userId,
                'booking_code' => $bookingCode,
                'check_in' => $data['check_in'],
                'check_out' => $data['check_out'],
                'guest_count' => $data['guest_count'],
                'checkin_time' => $data['checkin_time'] ?? '14:00',
                'checkout_time' => $data['checkout_time'] ?? '12:00',
                'status' => 'pending',
            ]);

            ReservationItem::query()->create([
                'reservation_id' => $reservation->id,
                'room_id' => $room->id,
                'room_type_id' => $roomType->id,
                'room_name' => $roomType->name,
                'price_per_night' => $roomType->price,
                'nights' => $nights,
                'subtotal' => $subtotal,
            ]);

            Payment::query()->create([
                'reservation_id' => $reservation->id,
                'amount' => $subtotal,
                'method' => $data['payment_method'],
                'status' => 'pending',
            ]);

            return $reservation;
        }, attempts: 3);

        $reservationHistory = collect($request->session()->get('reservation_history', []))
            ->push($reservation->getKey())
            ->unique()
            ->take(-50)
            ->values()
            ->all();
        $request->session()->put('reservation_history', $reservationHistory);

        $redirect = redirect()->route('booking.confirmation', $reservation);

        if ($midtrans->enabled()) {
            $payment = $reservation->payments()->latest('id')->first();

            if ($payment && ! $payment->isPaid()) {
                try {
                    $midtrans->createSnapForPayment($payment);
                    $redirect->with('open_snap', true);
                } catch (Throwable $exception) {
                    Log::warning('Midtrans snap token creation failed after booking', [
                        'reservation_id' => $reservation->id,
                        'error' => $exception->getMessage(),
                    ]);
                    $redirect->with('payment_error', 'Gateway pembayaran belum siap otomatis. Klik "Bayar Sekarang" untuk mencoba lagi.');
                }
            }
        }

        return $redirect;
    }

    public function confirmation(Reservation $reservation, MidtransService $midtrans)
    {
        $reservation->load(['guest', 'items.roomType', 'payments']);

        return view('pages.booking.success', [
            'reservation' => $reservation,
            'midtransEnabled' => $midtrans->enabled(),
            'midtransClientKey' => config('services.midtrans.client_key'),
            'snapJsUrl' => $midtrans->snapJsUrl(),
        ]);
    }
}

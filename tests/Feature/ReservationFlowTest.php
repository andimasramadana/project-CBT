<?php

namespace Tests\Feature;

use App\Models\Reservation;
use App\Models\Room;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ReservationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Http::fake([
            'https://app.sandbox.midtrans.com/*' => Http::response([
                'token' => 'snap-test-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-test-token',
            ], 201),
        ]);
        $this->seed(RoomTypeSeeder::class);
        $this->seed(RoomSeeder::class);
    }

    public function test_booking_uses_server_price_and_keeps_payment_pending(): void
    {
        $checkIn = now()->addDays(3)->toDateString();
        $checkOut = now()->addDays(5)->toDateString();

        $response = $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => $checkIn,
            'check_out' => $checkOut,
            'guest_count' => 2,
            'name' => 'Tamu Uji',
            'email' => 'tamu@example.test',
            'phone' => '08123456789',
            'payment_method' => 'bri',
            'price' => 1,
            'total' => 1,
        ]);

        $reservation = Reservation::query()->firstOrFail();

        $response->assertRedirect(route('booking.confirmation', $reservation));
        $this->assertDatabaseHas('reservation_items', [
            'reservation_id' => $reservation->id,
            'price_per_night' => 726188,
            'nights' => 2,
            'subtotal' => 1452376,
        ]);
        $this->assertDatabaseHas('payments', [
            'reservation_id' => $reservation->id,
            'amount' => 1452376,
            'status' => 'pending',
        ]);
        $this->assertSame('pending', $reservation->status);
    }

    public function test_room_is_not_double_booked_for_overlapping_dates(): void
    {
        Room::query()->delete();
        Room::query()->create([
            'room_type_id' => 1,
            'room_number' => '101',
            'status' => 'available',
        ]);

        $data = [
            'room_type_id' => 1,
            'check_in' => now()->addDays(3)->toDateString(),
            'check_out' => now()->addDays(5)->toDateString(),
            'guest_count' => 2,
            'name' => 'Tamu Uji',
            'email' => 'tamu@example.test',
            'phone' => '08123456789',
            'payment_method' => 'bri',
        ];

        $this->post(route('booking.store'), $data)->assertRedirect();
        $this->post(route('booking.store'), [...$data, 'email' => 'tamu2@example.test'])
            ->assertSessionHasErrors('room_type_id');

        $this->assertDatabaseCount('reservations', 1);
    }

    public function test_booking_rejects_guest_count_above_room_capacity(): void
    {
        $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(3)->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'guest_count' => 3,
            'name' => 'Tamu Uji',
            'email' => 'tamu@example.test',
            'phone' => '08123456789',
            'payment_method' => 'bri',
        ])->assertSessionHasErrors('guest_count');

        $this->assertDatabaseCount('reservations', 0);
    }
}

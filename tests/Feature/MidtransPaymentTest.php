<?php

namespace Tests\Feature;

use App\Models\CafeOrder;
use App\Models\MenuItem;
use App\Models\Payment;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\MenuCategorySeeder;
use Database\Seeders\MenuItemSeeder;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private string $serverKey = 'SB-Mid-server-test-key';

    protected function setUp(): void
    {
        parent::setUp();

        config()->set('services.midtrans.merchant_id', 'G123456789');
        config()->set('services.midtrans.client_key', 'SB-Mid-client-test-key');
        config()->set('services.midtrans.server_key', $this->serverKey);
        config()->set('services.midtrans.is_production', false);

        $this->seed([
            RoomTypeSeeder::class,
            RoomSeeder::class,
            MenuCategorySeeder::class,
            MenuItemSeeder::class,
        ]);
    }

    private function authenticateAsGuest(): User
    {
        $guest = User::factory()->create(['role' => User::ROLE_GUEST]);
        $this->actingAs($guest);

        return $guest;
    }

    private function createConfirmedReservation(): Reservation
    {
        $this->authenticateAsGuest();
        $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(3)->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'guest_count' => 1,
            'name' => 'Tamu Kafe',
            'email' => 'cafe-guest@example.test',
            'phone' => '08123456789',
            'payment_method' => 'bca',
        ])->assertRedirect();

        $reservation = Reservation::query()->firstOrFail();
        $reservation->update(['status' => 'confirmed']);

        return $reservation;
    }

    public function test_booking_creates_midtrans_snap_token_and_renders_pay_button(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-reservation-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-reservation-123',
            ], 201),
        ]);

        $this->authenticateAsGuest();
        $response = $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'guest_count' => 2,
            'name' => 'Budi Santoso',
            'email' => 'budi@example.test',
            'phone' => '081234567890',
            'payment_method' => 'mandiri',
        ]);

        $reservation = Reservation::query()->firstOrFail();
        $payment = $reservation->payments()->firstOrFail();

        $response->assertRedirect(route('booking.confirmation', $reservation));
        $this->assertSame('midtrans', $payment->gateway);
        $this->assertSame('snap-reservation-123', $payment->snap_token);
        $this->assertSame($reservation->booking_code, $payment->gateway_order_id);

        Http::assertSent(function ($request) {
            return $request->url() === 'https://app.sandbox.midtrans.com/snap/v1/transactions'
                && ($request['enabled_payments'] ?? null) === ['echannel'];
        });

        $this->get(route('booking.confirmation', $reservation))
            ->assertOk()
            ->assertSee('Bayar Sekarang via Midtrans')
            ->assertSee('snap-reservation-123');
    }

    public function test_booking_succeeds_gracefully_when_midtrans_api_fails(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'error_messages' => ['Midtrans temporarily unavailable'],
            ], 500),
        ]);

        $this->authenticateAsGuest();
        $response = $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(2)->toDateString(),
            'check_out' => now()->addDays(3)->toDateString(),
            'guest_count' => 1,
            'name' => 'Siti Aminah',
            'email' => 'siti@example.test',
            'phone' => '081234567891',
            'payment_method' => 'bca',
        ]);

        $reservation = Reservation::query()->firstOrFail();
        $payment = $reservation->payments()->firstOrFail();

        $response->assertRedirect(route('booking.confirmation', $reservation))
            ->assertSessionHas('payment_error');
        $this->assertNull($payment->snap_token);
        $this->assertSame('pending', $payment->status);
    }

    public function test_cafe_order_creates_midtrans_snap_token(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-cafe-456',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-cafe-456',
            ], 201),
        ]);

        $reservation = $this->createConfirmedReservation();
        $menuItem = MenuItem::query()->where('name', 'Nasi Goreng Hotel')->firstOrFail();

        $response = $this->post(route('cafe.orders.store'), [
            'reservation_id' => $reservation->id,
            'payment_method' => 'gopay',
            'items' => [
                ['menu_item_id' => $menuItem->id, 'quantity' => 2],
            ],
        ]);

        $order = CafeOrder::query()->firstOrFail();

        $response->assertRedirect(route('cafe.index'))
            ->assertSessionHas('order_reference', $order->id)
            ->assertSessionHas('open_cafe_snap', true);

        $this->assertSame('midtrans', $order->gateway);
        $this->assertSame('snap-cafe-456', $order->snap_token);
        $this->assertNotNull($order->gateway_order_id);
    }

    public function test_valid_webhook_updates_reservation_payment_and_prevents_downgrade(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-res-789',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-res-789',
            ], 201),
        ]);

        $this->authenticateAsGuest();
        $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(5)->toDateString(),
            'check_out' => now()->addDays(7)->toDateString(),
            'guest_count' => 2,
            'name' => 'Andi Wijaya',
            'email' => 'andi@example.test',
            'phone' => '081234567892',
            'payment_method' => 'bca',
        ]);

        $reservation = Reservation::query()->firstOrFail();
        $payment = $reservation->payments()->firstOrFail();
        $grossAmount = number_format((float) $payment->amount, 2, '.', '');
        $statusCode = '200';
        $signature = hash('sha512', $payment->gateway_order_id.$statusCode.$grossAmount.$this->serverKey);

        $this->postJson(route('payment.notification'), [
            'order_id' => $payment->gateway_order_id,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-midtrans-001',
            'payment_type' => 'bank_transfer',
        ])->assertOk();

        $payment->refresh();
        $reservation->refresh();

        $this->assertSame('paid', $payment->status);
        $this->assertSame('settlement', $payment->gateway_status);
        $this->assertSame('trx-midtrans-001', $payment->gateway_transaction_id);
        $this->assertSame('confirmed', $reservation->status);

        // Stale pending/expire notification must not downgrade an already paid payment.
        $expireSignature = hash('sha512', $payment->gateway_order_id.'202'.$grossAmount.$this->serverKey);
        $this->postJson(route('payment.notification'), [
            'order_id' => $payment->gateway_order_id,
            'status_code' => '202',
            'gross_amount' => $grossAmount,
            'signature_key' => $expireSignature,
            'transaction_status' => 'expire',
        ])->assertOk();

        $this->assertSame('paid', $payment->fresh()->status);
    }

    public function test_invalid_webhook_signature_is_rejected(): void
    {
        $this->postJson(route('payment.notification'), [
            'order_id' => 'WKR-INVALID',
            'status_code' => '200',
            'gross_amount' => '100000.00',
            'signature_key' => 'invalid-signature',
            'transaction_status' => 'settlement',
        ])->assertForbidden();
    }

    public function test_valid_webhook_updates_cafe_order_payment_status(): void
    {
        $order = CafeOrder::query()->create([
            'guest_name' => 'Tamu Kafe',
            'room_number' => '101',
            'total_amount' => 35000,
            'payment_method' => 'gopay',
            'payment_status' => 'pending',
            'status' => 'pending',
            'gateway' => 'midtrans',
            'gateway_order_id' => 'CAFE-TEST-001',
        ]);

        $grossAmount = '35000.00';
        $signature = hash('sha512', 'CAFE-TEST-001200'.$grossAmount.$this->serverKey);

        $this->postJson(route('payment.notification'), [
            'order_id' => 'CAFE-TEST-001',
            'status_code' => '200',
            'gross_amount' => $grossAmount,
            'signature_key' => $signature,
            'transaction_status' => 'settlement',
            'transaction_id' => 'trx-cafe-001',
            'payment_type' => 'gopay',
        ])->assertOk();

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertNotNull($order->paid_at);
    }

    public function test_finish_callback_syncs_status_and_redirects_to_confirmation(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-finish-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-finish-1',
            ], 201),
            'https://api.sandbox.midtrans.com/v2/*/status' => Http::response([
                'order_id' => 'WKR-FINISH-1',
                'transaction_status' => 'settlement',
                'transaction_id' => 'trx-finish-001',
                'payment_type' => 'qris',
            ], 200),
        ]);

        $this->authenticateAsGuest();
        $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(8)->toDateString(),
            'check_out' => now()->addDays(9)->toDateString(),
            'guest_count' => 1,
            'name' => 'Rina Kartika',
            'email' => 'rina@example.test',
            'phone' => '081234567893',
            'payment_method' => 'gopay',
        ]);

        $reservation = Reservation::query()->firstOrFail();
        $payment = $reservation->payments()->firstOrFail();

        $this->get(route('payment.finish', ['order_id' => $payment->gateway_order_id]))
            ->assertRedirect(route('booking.confirmation', $reservation));

        $this->assertSame('paid', $payment->fresh()->status);
        $this->assertSame('confirmed', $reservation->fresh()->status);
    }

    public function test_snap_token_endpoint_generates_retry_token_for_cafe(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-retry-999',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-retry-999',
            ], 201),
        ]);

        $order = CafeOrder::query()->create([
            'guest_name' => 'Tamu Retry',
            'room_number' => '301',
            'total_amount' => 50000,
            'payment_method' => 'bca',
            'payment_status' => 'pending',
            'status' => 'pending',
        ]);

        $this->postJson(route('cafe.orders.snap-token', $order))
            ->assertOk()
            ->assertJsonPath('token', 'snap-retry-999');

        $this->assertSame('snap-retry-999', $order->fresh()->snap_token);
    }

    public function test_admin_cannot_manually_update_midtrans_managed_payment(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-admin-1',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-admin-1',
            ], 201),
        ]);

        $this->authenticateAsGuest();
        $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(11)->toDateString(),
            'guest_count' => 1,
            'name' => 'Dewi Lestari',
            'email' => 'dewi@example.test',
            'phone' => '081234567894',
            'payment_method' => 'bca',
        ]);

        $payment = Payment::query()->firstOrFail();
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->patch(route('admin.payments.update', $payment), ['status' => 'paid'])
            ->assertRedirect(route('admin.payments.index'))
            ->assertSessionHasErrors('status');

        $this->assertSame('pending', $payment->fresh()->status);
    }
}

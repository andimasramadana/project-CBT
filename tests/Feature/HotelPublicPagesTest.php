<?php

namespace Tests\Feature;

use App\Models\MenuItem;
use App\Models\Reservation;
use App\Models\User;
use Database\Seeders\AmenitySeeder;
use Database\Seeders\MenuCategorySeeder;
use Database\Seeders\MenuItemSeeder;
use Database\Seeders\RoomSeeder;
use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class HotelPublicPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Http::fake([
            'https://app.sandbox.midtrans.com/*' => Http::response([
                'token' => 'snap-cafe-token',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-cafe-token',
            ], 201),
        ]);

        $this->seed([
            RoomTypeSeeder::class,
            AmenitySeeder::class,
            RoomSeeder::class,
            MenuCategorySeeder::class,
            MenuItemSeeder::class,
        ]);
    }

    public function test_all_source_public_pages_render(): void
    {
        foreach (['/', '/rooms', '/rooms/1', '/favorites', '/cafe', '/about', '/contact'] as $path) {
            $this->get($path)->assertOk();
        }
    }

    public function test_booking_and_cafe_order_require_login(): void
    {
        $this->get(route('booking.create'))->assertRedirect(route('login'));
        $this->post(route('booking.store'), [])->assertRedirect(route('login'));
        $this->post(route('cafe.orders.store'), [])->assertRedirect(route('login'));

        $this->assertDatabaseCount('reservations', 0);
        $this->assertDatabaseCount('cafe_orders', 0);
    }

    public function test_seeded_cafe_food_and_drinks_are_visible_to_public_visitors(): void
    {
        $this->get(route('cafe.index'))
            ->assertOk()
            ->assertSee('Ayam Goreng Kremes')
            ->assertSee('Kopi Tubruk')
            ->assertSee('Nasi goreng gurih dengan telur dan pelengkap khas kafe.')
            ->assertSee('Masuk untuk memesan')
            ->assertSee(route('login'))
            ->assertSee(route('register'))
            ->assertDontSee('+ Tambah')
            ->assertDontSee('data-cafe-form', false);
    }

    public function test_contact_form_stores_a_valid_message(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Tamu Uji',
            'email' => 'tamu@example.test',
            'message' => 'Mohon informasi reservasi.',
        ])->assertRedirect(route('contact'));

        $this->assertDatabaseHas('contact_messages', [
            'email' => 'tamu@example.test',
            'message' => 'Mohon informasi reservasi.',
        ]);
    }

    public function test_cafe_order_uses_menu_prices_and_stays_unpaid_until_verified(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_GUEST]);
        $this->actingAs($user);

        $this->post(route('booking.store'), [
            'room_type_id' => 1,
            'check_in' => now()->addDays(3)->toDateString(),
            'check_out' => now()->addDays(4)->toDateString(),
            'guest_count' => 1,
            'name' => 'Tamu Uji',
            'email' => 'tamu@example.test',
            'phone' => '08123456789',
            'payment_method' => 'bca',
        ])->assertRedirect();

        $reservation = Reservation::query()->firstOrFail();
        $reservation->update(['status' => 'confirmed']);
        $menuItem = MenuItem::query()->where('name', 'Nasi Goreng Hotel')->firstOrFail();

        $this->post(route('cafe.orders.store'), [
            'reservation_id' => $reservation->id,
            'payment_method' => 'bca',
            'items' => [
                ['menu_item_id' => $menuItem->id, 'quantity' => 2],
            ],
        ])->assertRedirect(route('cafe.index'));

        $this->assertDatabaseHas('cafe_orders', [
            'guest_name' => 'Tamu Uji',
            'room_number' => '101',
            'reservation_id' => $reservation->id,
            'user_id' => $user->id,
            'total_amount' => 20000,
            'payment_status' => 'pending',
        ]);
        $this->assertDatabaseHas('cafe_order_items', [
            'item_name' => 'Nasi Goreng Hotel',
            'unit_price' => 10000,
            'quantity' => 2,
            'subtotal' => 20000,
        ]);
    }
}

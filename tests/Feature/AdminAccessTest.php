<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\Review;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_routes_require_an_admin_account(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

        $user = User::factory()->create(['role' => 'guest']);
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_create_and_update_a_room_type_without_slug_or_order_inputs_and_choose_stars(): void
    {
        User::factory()->create([
            'name' => 'Hotel Admin',
            'email' => 'admin@example.test',
            'password' => 'secret-password',
            'role' => 'admin',
        ]);

        $this->post(route('admin.login.store'), [
            'email' => 'admin@example.test',
            'password' => 'secret-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->get(route('admin.room-types.create'))
            ->assertOk()
            ->assertDontSee('name="slug"', false)
            ->assertDontSee('name="sort_order"', false)
            ->assertSee('name="rating_stars"', false);

        $roomTypeData = [
            'name' => 'Executive Room',
            'type' => 'Kamar Hotel',
            'description' => 'Kamar uji untuk administrasi.',
            'price' => 500000,
            'original_price' => 600000,
            'image_url' => 'https://images.example.test/room.jpg',
            'bed' => '1 King Bed',
            'capacity' => 2,
            'size' => 32,
            'rating_stars' => 5,
            'rating_word' => 'Baik',
            'reviews' => 0,
            'distance' => '1 km dari pusat kota',
            'is_featured' => 1,
            'is_active' => 1,
            'amenities' => [],
        ];

        $this->post(route('admin.room-types.store'), $roomTypeData)->assertRedirect();
        $this->assertDatabaseHas('room_types', [
            'name' => 'Executive Room',
            'slug' => 'executive-room',
            'rating_score' => 10.0,
            'price' => 500000,
            'image' => 'https://images.example.test/room.jpg',
            'sort_order' => 0,
        ]);

        $roomType = RoomType::query()->where('name', 'Executive Room')->firstOrFail();
        $this->get(route('admin.room-types.edit', $roomType))
            ->assertOk()
            ->assertDontSee('name="slug"', false)
            ->assertDontSee('name="sort_order"', false)
            ->assertSee('name="rating_stars"', false);

        $this->put(route('admin.room-types.update', $roomType), [
            ...$roomTypeData,
            'name' => 'Executive Suite',
            'rating_stars' => 3,
        ])->assertRedirect();

        $this->assertDatabaseHas('room_types', [
            'id' => $roomType->id,
            'name' => 'Executive Suite',
            'slug' => 'executive-room',
            'rating_score' => 6.0,
            'sort_order' => 0,
        ]);

        $review = Review::query()->create([
            'room_type_id' => $roomType->id,
            'rating' => 5,
            'comment' => 'Pengalaman menginap yang menyenangkan.',
        ]);
        $this->patch(route('admin.reviews.update', $review), ['is_approved' => true])
            ->assertRedirect(route('admin.reviews.index'));

        $this->assertDatabaseHas('room_types', [
            'id' => $roomType->id,
            'rating_score' => 6.0,
            'rating_word' => 'Baik',
            'reviews' => 1,
        ]);

        $this->post(route('admin.room-types.store'), [
            ...$roomTypeData,
            'name' => 'Superior Room',
            'rating_stars' => 2,
        ])->assertRedirect();

        $this->assertDatabaseHas('room_types', [
            'name' => 'Superior Room',
            'sort_order' => 1,
        ]);
    }

    public function test_admin_can_manage_amenities_and_hotel_settings(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin);

        $this->get(route('admin.amenities.index'))->assertOk();
        $this->post(route('admin.amenities.store'), [
            'name' => 'Wi-Fi gratis',
            'category' => 'Konektivitas',
            'icon' => 'wifi',
        ])->assertRedirect(route('admin.amenities.index'));
        $this->assertDatabaseHas('amenities', ['name' => 'Wi-Fi gratis']);

        $amenity = Amenity::query()->firstOrFail();
        $this->put(route('admin.amenities.update', $amenity), [
            'name' => 'Wi-Fi cepat',
            'category' => 'Konektivitas',
            'icon' => 'wifi',
        ])->assertRedirect(route('admin.amenities.index'));
        $this->assertDatabaseHas('amenities', ['name' => 'Wi-Fi cepat']);

        $this->get(route('admin.settings.edit'))->assertOk();
        $this->put(route('admin.settings.update'), [
            'settings' => [
                'name' => 'Wikrama Hotel',
                'address' => 'Jalan Raya Wangun',
                'phone' => '+6285772013534',
                'email' => 'reservasi@example.test',
                'reception_hours' => 'Buka 24 jam',
            ],
        ])->assertRedirect(route('admin.settings.edit'));
        $this->assertDatabaseHas('hotel_settings', [
            'key' => 'name',
            'value' => 'Wikrama Hotel',
        ]);
        $this->get(route('home'))->assertOk()->assertSee('+6285772013534');

        $this->get(route('admin.reviews.index'))->assertOk();

        $review = Review::query()->create(['rating' => 5, 'comment' => 'Pengalaman menginap yang menyenangkan.']);
        $this->patch(route('admin.reviews.update', $review), ['is_approved' => 1])
            ->assertRedirect(route('admin.reviews.index'));
        $this->assertDatabaseHas('reviews', ['id' => $review->id, 'is_approved' => true]);

        $this->delete(route('admin.reviews.destroy', $review))->assertRedirect(route('admin.reviews.index'));
        $this->delete(route('admin.amenities.destroy', $amenity))->assertRedirect(route('admin.amenities.index'));
    }
}

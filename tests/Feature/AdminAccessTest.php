<?php

namespace Tests\Feature;

use App\Models\Amenity;
use App\Models\Review;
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

    public function test_admin_can_sign_in_and_create_a_room_type(): void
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

        $this->post(route('admin.room-types.store'), [
            'name' => 'Executive Room',
            'slug' => 'executive-room',
            'type' => 'Kamar Hotel',
            'description' => 'Kamar uji untuk administrasi.',
            'price' => 500000,
            'original_price' => 600000,
            'image_url' => 'https://images.example.test/room.jpg',
            'bed' => '1 King Bed',
            'capacity' => 2,
            'size' => 32,
            'rating_score' => 8.5,
            'rating_word' => 'Baik',
            'reviews' => 0,
            'distance' => '1 km dari pusat kota',
            'is_featured' => 1,
            'is_active' => 1,
            'sort_order' => 0,
            'amenities' => [],
        ])->assertRedirect();

        $this->assertDatabaseHas('room_types', [
            'slug' => 'executive-room',
            'price' => 500000,
            'image' => 'https://images.example.test/room.jpg',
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

<?php

namespace Tests\Feature;

use Database\Seeders\RoomTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FavoritesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoomTypeSeeder::class);
    }

    public function test_visitor_can_save_and_remove_favorite_room_in_session(): void
    {
        $this->post(route('favorites.store', 1))->assertRedirect();
        $this->get(route('favorites.index'))->assertSee('Deluxe King Room');

        $this->delete(route('favorites.destroy', 1))->assertRedirect();
        $this->get(route('favorites.index'))->assertSee('Belum ada yang disimpan');
    }
}

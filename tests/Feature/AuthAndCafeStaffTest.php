<?php

namespace Tests\Feature;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use App\Models\User;
use Database\Seeders\MenuCategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndCafeStaffTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_register_but_cannot_choose_a_privileged_role(): void
    {
        $response = $this->post(route('register.store'), [
            'name' => 'Tamu Wikrama',
            'email' => 'guest@example.test',
            'password' => 'guest-password',
            'password_confirmation' => 'guest-password',
            'role' => User::ROLE_ADMIN,
        ]);

        $response->assertRedirect(route('home'));
        $user = User::query()->where('email', 'guest@example.test')->firstOrFail();
        $this->assertSame(User::ROLE_GUEST, $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_login_redirects_admin_and_cafe_staff_to_their_own_workspaces(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => 'admin-password',
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertRedirect(route('admin.dashboard'));

        $this->post(route('logout'))->assertRedirect(route('home'));
        $staff = User::factory()->create([
            'email' => 'cafe@example.test',
            'password' => 'cafe-password',
            'role' => User::ROLE_CAFE_STAFF,
        ]);

        $this->post(route('login.store'), [
            'email' => $staff->email,
            'password' => 'cafe-password',
        ])->assertRedirect(route('cafe-manager.menu-items.index'));
    }

    public function test_cafe_staff_can_manage_menu_items_that_guests_see_and_cannot_access_hotel_admin(): void
    {
        $this->seed(MenuCategorySeeder::class);
        $category = MenuCategory::query()->where('slug', 'minuman')->firstOrFail();
        $staff = User::factory()->create(['role' => User::ROLE_CAFE_STAFF]);
        $this->actingAs($staff);

        $this->get(route('cafe-manager.menu-items.index'))->assertOk();
        $this->get(route('cafe-manager.menu-items.create'))->assertOk();
        $this->post(route('cafe-manager.menu-items.store'), [
            'menu_category_id' => $category->id,
            'name' => 'Es Teh Wikrama',
            'description' => 'Teh dingin racikan kafe.',
            'price' => 7000,
            'is_available' => 1,
        ])->assertRedirect(route('cafe-manager.menu-items.index'));

        $item = MenuItem::query()->where('name', 'Es Teh Wikrama')->firstOrFail();
        $this->assertModelExists($item);
        $this->post(route('logout'))->assertRedirect(route('home'));
        $this->get(route('cafe.index'))->assertOk()->assertSee('Es Teh Wikrama');

        $this->actingAs($staff);
        $this->get(route('cafe-manager.menu-items.edit', $item))->assertOk();
        $this->put(route('cafe-manager.menu-items.update', $item), [
            'menu_category_id' => $category->id,
            'name' => 'Es Teh Manis',
            'description' => 'Teh manis dingin.',
            'price' => 8000,
            'is_available' => 1,
        ])->assertRedirect(route('cafe-manager.menu-items.index'));
        $this->assertDatabaseHas('menu_items', ['id' => $item->id, 'name' => 'Es Teh Manis']);

        $this->get(route('admin.dashboard'))->assertForbidden();
        $this->get(route('admin.rooms.index'))->assertForbidden();

        $this->delete(route('cafe-manager.menu-items.destroy', $item))
            ->assertRedirect(route('cafe-manager.menu-items.index'));
        $this->assertDatabaseMissing('menu_items', ['id' => $item->id]);
    }

    public function test_cafe_staff_can_manage_categories_but_admin_can_create_staff_accounts(): void
    {
        $staff = User::factory()->create(['role' => User::ROLE_CAFE_STAFF]);
        $this->actingAs($staff);

        $this->get(route('cafe-manager.menu-categories.create'))->assertOk();
        $this->post(route('cafe-manager.menu-categories.store'), [
            'name' => 'Dessert',
            'slug' => 'dessert',
            'sort_order' => 2,
            'is_active' => 1,
        ])->assertRedirect(route('cafe-manager.menu-categories.index'));

        $category = MenuCategory::query()->where('slug', 'dessert')->firstOrFail();
        $this->get(route('cafe-manager.menu-categories.edit', $category))->assertOk();
        $this->put(route('cafe-manager.menu-categories.update', $category), [
            'name' => 'Hidangan Penutup',
            'slug' => 'hidangan-penutup',
            'sort_order' => 2,
            'is_active' => 1,
        ])->assertRedirect(route('cafe-manager.menu-categories.index'));
        $this->delete(route('cafe-manager.menu-categories.destroy', $category))
            ->assertRedirect(route('cafe-manager.menu-categories.index'));
        $this->assertDatabaseMissing('menu_categories', ['id' => $category->id]);

        $this->post(route('logout'));
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);
        $this->get(route('admin.cafe-staff.create'))->assertOk();
        $this->post(route('admin.cafe-staff.store'), [
            'name' => 'Penjaga Kafe',
            'email' => 'penjaga@example.test',
            'password' => 'staff-password',
            'password_confirmation' => 'staff-password',
        ])->assertRedirect(route('admin.cafe-staff.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'penjaga@example.test',
            'role' => User::ROLE_CAFE_STAFF,
        ]);

        $cafeStaff = User::query()->where('email', 'penjaga@example.test')->firstOrFail();
        $this->get(route('admin.cafe-staff.index'))->assertOk()->assertSee('penjaga@example.test');
        $this->get(route('admin.cafe-staff.edit', $cafeStaff))->assertOk();
        $this->put(route('admin.cafe-staff.update', $cafeStaff), [
            'name' => 'Penjaga Kafe Senior',
            'email' => 'senior@example.test',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('admin.cafe-staff.index'));
        $this->assertDatabaseHas('users', ['id' => $cafeStaff->id, 'name' => 'Penjaga Kafe Senior']);
        $this->delete(route('admin.cafe-staff.destroy', $cafeStaff))
            ->assertRedirect(route('admin.cafe-staff.index'));
        $this->assertDatabaseMissing('users', ['id' => $cafeStaff->id]);
    }

    public function test_guests_cannot_open_cafe_staff_workspace(): void
    {
        $this->get(route('cafe-manager.menu-items.index'))->assertRedirect(route('login'));

        $guest = User::factory()->create(['role' => User::ROLE_GUEST]);
        $this->actingAs($guest)
            ->get(route('cafe-manager.menu-items.index'))
            ->assertForbidden();
    }
}

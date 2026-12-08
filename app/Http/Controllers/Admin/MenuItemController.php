<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MenuItemController extends Controller
{
    public function index(Request $request): View
    {
        $items = MenuItem::query()->with('category')->orderBy('name')->paginate(20);

        return view('admin.menu-items.index', [
            'items' => $items,
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.menu-items.form', [
            'item' => new MenuItem(['is_available' => true]),
            'categories' => MenuCategory::query()->orderBy('sort_order')->get(),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(StoreMenuItemRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['image'] = $data['image_url'] ?? null;
        unset($data['image_url']);

        MenuItem::query()->create($data);

        return to_route($this->routePrefix($request).'.menu-items.index')
            ->with('status', 'Menu berhasil ditambahkan.');
    }

    public function edit(Request $request, MenuItem $menuItem): View
    {
        return view('admin.menu-items.form', [
            'item' => $menuItem,
            'categories' => MenuCategory::query()->orderBy('sort_order')->get(),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function update(StoreMenuItemRequest $request, MenuItem $menuItem): RedirectResponse
    {
        $data = $request->validated();
        if (! empty($data['image_url'])) {
            $data['image'] = $data['image_url'];
        }
        unset($data['image_url']);

        $menuItem->update($data);

        return to_route($this->routePrefix($request).'.menu-items.index')
            ->with('status', 'Menu berhasil diperbarui.');
    }

    public function destroy(Request $request, MenuItem $menuItem): RedirectResponse
    {
        if ($menuItem->orderItems()->exists()) {
            return back()->withErrors(['menu_item' => 'Menu dengan riwayat transaksi tidak dapat dihapus. Nonaktifkan menu tersebut.']);
        }

        $menuItem->delete();

        return to_route($this->routePrefix($request).'.menu-items.index')
            ->with('status', 'Menu berhasil dihapus.');
    }

    private function routePrefix(Request $request): string
    {
        return $request->user()->isCafeStaff() ? 'cafe-manager' : 'admin';
    }
}

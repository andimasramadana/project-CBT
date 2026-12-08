<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MenuCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MenuCategoryController extends Controller
{
    public function index(Request $request): View
    {
        $categories = MenuCategory::query()->withCount('items')->orderBy('sort_order')->paginate(20);

        return view('admin.menu-categories.index', [
            'categories' => $categories,
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function create(Request $request): View
    {
        return view('admin.menu-categories.form', [
            'category' => new MenuCategory(['is_active' => true]),
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']);
        MenuCategory::query()->create($data);

        return to_route($this->routePrefix($request).'.menu-categories.index')->with('status', 'Kategori berhasil dibuat.');
    }

    public function edit(Request $request, MenuCategory $menuCategory): View
    {
        return view('admin.menu-categories.form', [
            'category' => $menuCategory,
            'routePrefix' => $this->routePrefix($request),
        ]);
    }

    public function update(Request $request, MenuCategory $menuCategory): RedirectResponse
    {
        $data = $this->validatedData($request, $menuCategory);
        $data['slug'] = Str::slug($data['slug'] ?: $data['name']);
        $menuCategory->update($data);

        return to_route($this->routePrefix($request).'.menu-categories.index')->with('status', 'Kategori berhasil diperbarui.');
    }

    public function destroy(Request $request, MenuCategory $menuCategory): RedirectResponse
    {
        if ($menuCategory->items()->exists()) {
            return back()->withErrors(['category' => 'Kategori masih memiliki menu. Pindahkan menu terlebih dahulu.']);
        }

        $menuCategory->delete();

        return to_route($this->routePrefix($request).'.menu-categories.index')->with('status', 'Kategori berhasil dihapus.');
    }

    private function validatedData(Request $request, ?MenuCategory $category = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:160', Rule::unique('menu_categories', 'slug')->ignore($category)],
            'sort_order' => ['required', 'integer', 'min:0', 'max:65535'],
            'is_active' => ['required', 'boolean'],
        ]);
    }

    private function routePrefix(Request $request): string
    {
        return $request->user()->isCafeStaff() ? 'cafe-manager' : 'admin';
    }
}

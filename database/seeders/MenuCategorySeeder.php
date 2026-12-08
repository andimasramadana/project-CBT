<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use Illuminate\Database\Seeder;

class MenuCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['name' => 'Makanan', 'slug' => 'makanan', 'sort_order' => 0],
            ['name' => 'Minuman', 'slug' => 'minuman', 'sort_order' => 1],
        ] as $category) {
            MenuCategory::query()->updateOrCreate(
                ['slug' => $category['slug']],
                [...$category, 'is_active' => true],
            );
        }
    }
}

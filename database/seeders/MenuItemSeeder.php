<?php

namespace Database\Seeders;

use App\Models\MenuCategory;
use App\Models\MenuItem;
use Illuminate\Database\Seeder;
use RuntimeException;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        $categories = MenuCategory::query()->get()->keyBy('slug');
        $items = [
            ['name' => 'Nasi Goreng Hotel', 'description' => 'Nasi goreng gurih dengan telur dan pelengkap khas kafe.', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1603133872878-684f208fb84b?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Ketan Susu', 'description' => 'Ketan hangat disajikan dengan susu kental manis.', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1563805042-7684c019e1cb?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Pangsit Kuah', 'description' => 'Pangsit lembut dalam kuah kaldu hangat.', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Roti Bakar', 'description' => 'Roti panggang dengan pilihan rasa manis untuk teman bersantai.', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1525351484163-7529414344d8?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Cireng Rujak', 'description' => 'Cireng renyah disajikan dengan sambal rujak.', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1601050690597-df0568f70950?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Mie Goreng Jawa', 'description' => 'Mie goreng berbumbu dengan sayuran dan telur.', 'price' => 22000, 'image' => 'https://images.unsplash.com/photo-1569718212165-3a8278d5f624?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Ayam Goreng Kremes', 'description' => 'Ayam goreng berbumbu dengan kremesan, nasi, dan sambal.', 'price' => 32000, 'image' => 'https://images.unsplash.com/photo-1555939594-58d7cb561ad1?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Soto Ayam', 'description' => 'Soto ayam kuah kuning dengan nasi dan pelengkap.', 'price' => 28000, 'image' => 'https://images.unsplash.com/photo-1547592180-85f173990554?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Pisang Goreng', 'description' => 'Pisang goreng hangat, cocok sebagai camilan sore.', 'price' => 18000, 'image' => 'https://images.unsplash.com/photo-1601050690117-94f5f6fa8bd7?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Kentang Goreng', 'description' => 'Kentang goreng renyah dengan saus cocol.', 'price' => 18000, 'image' => 'https://images.unsplash.com/photo-1573080496219-bb080dd4f877?q=80&w=800', 'category' => 'makanan'],
            ['name' => 'Teh Tarik', 'description' => 'Teh susu berbuih yang diracik dan ditarik hingga lembut.', 'price' => 5000, 'image' => 'https://images.unsplash.com/photo-1556679343-c7306c1976bc?q=80&w=800', 'category' => 'minuman'],
            ['name' => 'Matcha Latte', 'description' => 'Minuman matcha dengan susu, tersedia dingin atau hangat.', 'price' => 18000, 'image' => 'https://images.unsplash.com/photo-1515823064-d6e0c04616a7?q=80&w=800', 'category' => 'minuman'],
            ['name' => 'Es Kopi Susu', 'description' => 'Kopi espresso, susu, dan gula aren disajikan dingin.', 'price' => 18000, 'image' => 'https://images.unsplash.com/photo-1461023058943-07fcbe16d735?q=80&w=800', 'category' => 'minuman'],
            ['name' => 'Kopi Tubruk', 'description' => 'Kopi hitam seduh dengan karakter rasa kuat.', 'price' => 15000, 'image' => 'https://images.unsplash.com/photo-1511920170033-f8396924c348?q=80&w=800', 'category' => 'minuman'],
            ['name' => 'Es Teh Manis', 'description' => 'Teh hitam manis disajikan dingin.', 'price' => 10000, 'image' => 'https://images.unsplash.com/photo-1499638673689-79a0b5115d87?q=80&w=800', 'category' => 'minuman'],
            ['name' => 'Wedang Jahe', 'description' => 'Minuman jahe hangat dengan rasa rempah yang menenangkan.', 'price' => 15000, 'image' => 'https://images.unsplash.com/photo-1576092768241-dec231879fc3?q=80&w=800', 'category' => 'minuman'],
            ['name' => 'Jus Jeruk', 'description' => 'Jus jeruk segar, pilihan menyegarkan saat cuaca hangat.', 'price' => 18000, 'image' => 'https://images.unsplash.com/photo-1613478223719-2ab802602423?q=80&w=800', 'category' => 'minuman'],
        ];

        foreach ($items as $item) {
            $category = $categories->get($item['category']);
            unset($item['category']);

            if (! $category) {
                throw new RuntimeException('Seed the cafe menu categories before seeding menu items.');
            }

            MenuItem::query()->updateOrCreate(
                ['name' => $item['name']],
                [...$item, 'menu_category_id' => $category->id, 'is_available' => true],
            );
        }
    }
}

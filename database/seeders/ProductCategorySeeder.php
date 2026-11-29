<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['Knitwear', 'knitwear', 'Shirt'],
            ['Sports', 'sports', 'Trophy'],
            ['Kids', 'kids', 'Baby'],
            ['Denim', 'denim', 'Layers'],
            ['Garments', 'garments', 'Shirt'],
        ] as $index => [$name, $slug, $icon]) {
            $category = ProductCategory::firstOrCreate(['slug' => $slug], [
                'name' => $name,
                'icon' => $icon,
                'sort_order' => $index + 1,
                'is_active' => true,
                'show_in_menu' => true,
                'is_default' => true,
            ]);
            if (! $category->icon) $category->update(['icon' => $icon]);
        }
    }
}

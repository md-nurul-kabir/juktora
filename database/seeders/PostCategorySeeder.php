<?php

namespace Database\Seeders;

use App\Models\PostCategory;
use Illuminate\Database\Seeder;

class PostCategorySeeder extends Seeder
{
    public function run(): void
    {
        foreach (['Clothing', 'Garments', 'Fashion', 'Sports', 'Denim', 'Sourcing'] as $index => $name) {
            PostCategory::firstOrCreate(['slug' => str($name)->slug()], [
                'name' => $name,
                'sort_order' => $index + 1,
                'is_active' => true,
            ]);
        }
    }
}

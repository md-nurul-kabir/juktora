<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
use App\Models\ProductCategory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            "name" => $name,
            "slug" => Str::slug($name) . "-" . fake()->unique()->randomNumber(5),
            "product_category_id" => ProductCategory::factory(),
            "subcategory" => "Activewear",
            "description" => fake()->sentence(),
            "fabrication" => "100% cotton",
            "gsm_range" => "180-220 GSM",
            "is_featured" => false,
            "is_active" => true,
        ];
    }
}

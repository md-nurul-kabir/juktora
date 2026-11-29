<?php

namespace Database\Factories;

use App\Models\ProjectCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectCategoryFactory extends Factory
{
    protected $model = ProjectCategory::class;

    public function definition(): array
    {
        $name = ucfirst($this->faker->unique()->word());

        return ['name' => ['en' => $name, 'bn' => 'বিভাগ'], 'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)), 'is_active' => true, 'sort_order' => 0];
    }
}

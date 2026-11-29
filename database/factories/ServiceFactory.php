<?php

namespace Database\Factories;

use App\Models\Service;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ServiceFactory extends Factory
{
    protected $model = Service::class;

    public function definition(): array
    {
        $title = ucfirst($this->faker->unique()->words(3, true));

        return [
            'title' => ['en' => $title, 'bn' => 'সেবা '.$this->faker->unique()->numberBetween(1, 99999)],
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'short_description' => ['en' => $this->faker->sentence(), 'bn' => 'সংক্ষিপ্ত বিবরণ'],
            'description' => ['en' => '<p>'.$this->faker->paragraph().'</p>'],
            'icon' => 'Globe',
            'features' => ['en' => ['Fast', 'Secure']],
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function inactive(): static
    {
        return $this->state(['is_active' => false]);
    }
}

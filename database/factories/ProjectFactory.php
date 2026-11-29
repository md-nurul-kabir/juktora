<?php

namespace Database\Factories;

use App\Models\Project;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ProjectFactory extends Factory
{
    protected $model = Project::class;

    public function definition(): array
    {
        $title = ucfirst($this->faker->unique()->words(3, true));

        return [
            'title' => ['en' => $title],
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'summary' => ['en' => $this->faker->sentence()],
            'description' => ['en' => '<p>'.$this->faker->paragraph().'</p>'],
            'client_name' => null,
            'link_url' => null,
            'tech_stack' => ['Laravel', 'Vue'],
            'year' => 2026,
            'is_featured' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }

    public function featured(): static
    {
        return $this->state(['is_featured' => true]);
    }
}

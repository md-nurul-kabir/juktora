<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    protected $model = Post::class;

    public function definition(): array
    {
        $title = ucfirst($this->faker->unique()->words(4, true));

        return [
            'user_id' => User::factory(),
            'title' => ['en' => $title],
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'excerpt' => ['en' => $this->faker->sentence()],
            'body' => ['en' => '<p>'.$this->faker->paragraph().'</p>'],
            'status' => 'published',
            'published_at' => now()->subDay(),
        ];
    }

    public function draft(): static
    {
        return $this->state(['status' => 'draft', 'published_at' => null]);
    }
}

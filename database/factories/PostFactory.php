<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence();

        return [
            "user_id" => User::factory(),
            "title" => $title,
            "slug" => Str::slug($title) . "-" . fake()->unique()->randomNumber(5),
            "excerpt" => fake()->sentence(),
            "body" => "<p>" . fake()->paragraphs(3, true) . "</p>",
            "status" => "draft",
            "published_at" => null,
        ];
    }
}

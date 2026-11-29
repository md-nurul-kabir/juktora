<?php

namespace Database\Factories;

use App\Models\TeamMember;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeamMemberFactory extends Factory
{
    protected $model = TeamMember::class;

    public function definition(): array
    {
        return [
            'name' => ['en' => $this->faker->name(), 'bn' => 'সদস্য'],
            'position' => ['en' => 'Software Engineer', 'bn' => 'সফটওয়্যার ইঞ্জিনিয়ার'],
            'bio' => ['en' => $this->faker->sentence()],
            'links' => [['type' => 'linkedin', 'url' => 'https://linkedin.com/in/example']],
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}

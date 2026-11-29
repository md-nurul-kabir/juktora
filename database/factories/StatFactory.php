<?php

namespace Database\Factories;

use App\Models\Stat;
use Illuminate\Database\Eloquent\Factories\Factory;

class StatFactory extends Factory
{
    protected $model = Stat::class;

    public function definition(): array
    {
        return ['label' => ['en' => 'Projects'], 'value' => '10', 'icon' => null, 'is_active' => true, 'sort_order' => 0];
    }
}

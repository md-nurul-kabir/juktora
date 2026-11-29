<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

class ClientFactory extends Factory
{
    protected $model = Client::class;

    public function definition(): array
    {
        return ['name' => $this->faker->company(), 'website' => 'https://example.com', 'is_active' => true, 'sort_order' => 0];
    }
}

<?php

namespace Database\Factories;

use App\Models\Faq;
use Illuminate\Database\Eloquent\Factories\Factory;

class FaqFactory extends Factory
{
    protected $model = Faq::class;

    public function definition(): array
    {
        return ['question' => ['en' => $this->faker->sentence().'?', 'bn' => 'প্রশ্ন?'], 'answer' => ['en' => $this->faker->paragraph(), 'bn' => 'উত্তর'], 'is_active' => true, 'sort_order' => 0];
    }
}

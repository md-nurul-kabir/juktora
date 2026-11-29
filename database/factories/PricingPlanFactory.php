<?php

namespace Database\Factories;

use App\Models\PricingPlan;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PricingPlanFactory extends Factory
{
    protected $model = PricingPlan::class;

    public function definition(): array
    {
        $name = ucfirst($this->faker->unique()->words(2, true));

        return [
            'name' => ['en' => $name, 'bn' => 'প্ল্যান'],
            'slug' => Str::slug($name).'-'.Str::lower(Str::random(4)),
            'group_key' => 'websites',
            'group' => ['en' => 'Websites'],
            'audience' => ['en' => 'Small businesses'],
            'price_label' => ['en' => 'Custom quote'],
            'features' => ['en' => ['One', 'Two']],
            'is_highlighted' => false,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}

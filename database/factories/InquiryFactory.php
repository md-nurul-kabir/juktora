<?php

namespace Database\Factories;

use App\Models\Inquiry;
use Illuminate\Database\Eloquent\Factories\Factory;

class InquiryFactory extends Factory
{
    protected $model = Inquiry::class;

    public function definition(): array
    {
        return [
            'type' => 'contact', 'locale' => 'en', 'name' => $this->faker->name(), 'email' => $this->faker->safeEmail(),
            'phone' => '01933190565', 'message' => $this->faker->paragraph(), 'status' => 'new', 'auto_reply_status' => 'sent',
        ];
    }

    public function configure(): static
    {
        return $this->afterCreating(fn (Inquiry $inquiry) => $inquiry->forceFill(['reference' => Inquiry::referenceFor($inquiry->id)])->save());
    }
}

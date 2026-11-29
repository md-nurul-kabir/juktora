<?php

namespace Database\Factories;

use App\Models\SitePage;
use Illuminate\Database\Eloquent\Factories\Factory;

class SitePageFactory extends Factory
{
    protected $model = SitePage::class;

    public function definition(): array
    {
        return ['slug' => 'about', 'title' => ['en' => 'About', 'bn' => 'সম্পর্কে'], 'subtitle' => ['en' => 'Subtitle'], 'body' => ['en' => '<p>Body</p>'], 'sections' => ['en' => []]];
    }
}

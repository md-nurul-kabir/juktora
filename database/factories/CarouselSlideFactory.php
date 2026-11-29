<?php
namespace Database\Factories;
use App\Models\CarouselSlide;
use Illuminate\Database\Eloquent\Factories\Factory;
class CarouselSlideFactory extends Factory { protected $model=CarouselSlide::class; public function definition(): array { return ['title'=>$this->faker->sentence(4),'subtitle'=>$this->faker->sentence(),'image'=>null,'link_url'=>null,'button_label'=>null,'sort_order'=>0,'is_active'=>true]; } }

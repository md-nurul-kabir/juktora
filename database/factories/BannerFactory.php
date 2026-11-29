<?php
namespace Database\Factories;
use App\Models\Banner;
use Illuminate\Database\Eloquent\Factories\Factory;
class BannerFactory extends Factory { protected $model=Banner::class; public function definition(): array { return ['placement'=>'home_sidebar','title'=>$this->faker->sentence(3),'image'=>null,'link_url'=>null,'open_in_new_tab'=>false,'sort_order'=>0,'is_active'=>true]; } }

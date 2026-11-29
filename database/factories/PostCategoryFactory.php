<?php
namespace Database\Factories;
use App\Models\PostCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;
class PostCategoryFactory extends Factory { protected $model=PostCategory::class; public function definition(): array { $name=$this->faker->unique()->words(2,true); return ['name'=>$name,'slug'=>Str::slug($name),'description'=>$this->faker->sentence(),'sort_order'=>0,'is_active'=>true]; } }

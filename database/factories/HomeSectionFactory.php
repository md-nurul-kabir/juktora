<?php
namespace Database\Factories;
use App\Models\HomeSection;
use Illuminate\Database\Eloquent\Factories\Factory;
class HomeSectionFactory extends Factory { protected $model=HomeSection::class; public function definition(): array { return ['key'=>'showcase','title'=>'Garments','highlight'=>'Showcase','subtitle'=>null,'item_limit'=>6,'config'=>['source'=>'featured','category_slug'=>null],'is_visible'=>true,'sort_order'=>0]; } }

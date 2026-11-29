<?php
namespace Database\Factories;
use App\Models\Stat;
use Illuminate\Database\Eloquent\Factories\Factory;
class StatFactory extends Factory { protected $model=Stat::class; public function definition(): array { return ['label'=>'Dhaka head office','value'=>'Dhaka','icon'=>null,'sort_order'=>0,'is_active'=>true]; } }

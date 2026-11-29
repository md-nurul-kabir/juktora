<?php

namespace Database\Seeders;

use App\Models\Stat;
use Illuminate\Database\Seeder;

class StatSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['Dhaka', 'Head office'], ['Sourcing', 'Service'], ['Quality', 'Focus'], ['Partnership', 'Approach']] as $index => [$value, $label]) {
            Stat::firstOrCreate(['label' => $label], ['value' => $value, 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}

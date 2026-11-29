<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (config('site.settings', []) as $definition) {
            Setting::firstOrCreate(['key' => $definition['key']], [
                'value' => $definition['default'] === null ? null : (string) $definition['default'],
                'group' => $definition['group'],
                'is_public' => $definition['public'],
            ]);
        }
    }
}

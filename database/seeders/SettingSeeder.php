<?php

namespace Database\Seeders;

use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Database\Seeder;

/** Writes registry defaults for missing keys only (never overwrites admin edits). */
class SettingSeeder extends Seeder
{
    public function run(): void
    {
        foreach (SiteSettings::definitions() as $key => $definition) {
            if ($definition['type'] === 'image' || Setting::where('key', $key)->exists()) {
                continue;
            }
            SiteSettings::put($key, $definition['default']);
        }
        SiteSettings::clearCache();
    }
}

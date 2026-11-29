<?php

namespace App\Actions\Settings;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

class UpsertSetting
{
    public function handle(string $key, ?string $value, string $group = "general", bool $isPublic = false): Setting
    {
        $setting = Setting::updateOrCreate(
            ["key" => $key],
            ["value" => $value, "group" => $group, "is_public" => $isPublic]
        );

        Cache::forget("settings.public");

        return $setting;
    }
}

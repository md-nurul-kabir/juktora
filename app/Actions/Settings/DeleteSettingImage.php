<?php

namespace App\Actions\Settings;

use App\Models\Setting;
use App\Services\MediaService;
use App\Support\SiteSettings;

class DeleteSettingImage
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(string $key): void
    {
        $old = Setting::where('key', $key)->value('value');
        SiteSettings::put($key, null);
        $this->media->delete($old);
    }
}

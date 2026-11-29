<?php

namespace App\Actions\Settings;

use App\Models\Setting;
use App\Services\MediaService;
use App\Support\SiteSettings;
use Illuminate\Http\UploadedFile;
use Throwable;

class UploadSettingImage
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(string $key, UploadedFile $file): ?string
    {
        $old = Setting::where('key', $key)->value('value');
        $path = $this->media->store($file, 'branding');
        try {
            SiteSettings::put($key, $path);
        } catch (Throwable $e) {
            $this->media->delete($path);

            throw $e;
        }
        $this->media->delete($old);

        return $this->media->url($path);
    }
}

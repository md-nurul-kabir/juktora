<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Resources\Json\JsonResource;

/** Helpers for public resources: localised values with English fallback. */
abstract class LocalizedResource extends JsonResource
{
    protected function t(string $field): ?string
    {
        $value = $this->resource->getTranslation($field, app()->getLocale());

        return is_string($value) && $value !== '' ? $value : null;
    }

    protected function list(string $field): array
    {
        $value = $this->resource->getTranslation($field, app()->getLocale());

        return is_array($value) ? array_values($value) : [];
    }

    protected function url(?string $path): ?string
    {
        return app(MediaService::class)->url($path);
    }
}

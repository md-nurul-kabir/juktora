<?php

namespace App\Http\Resources\Admin;

use App\Services\MediaService;
use Illuminate\Http\Resources\Json\JsonResource;

/** Admin resources return {en, bn} for translatable fields plus bn_missing. */
abstract class AdminResource extends JsonResource
{
    protected function both(array $fields): array
    {
        $out = [];
        foreach ($fields as $field) {
            $values = $this->resource->getTranslations($field);
            $out[$field] = ['en' => $values['en'] ?? null, 'bn' => $values['bn'] ?? null];
        }

        return $out;
    }

    protected function url(?string $path): ?string
    {
        return app(MediaService::class)->url($path);
    }

    protected function meta(): array
    {
        return [
            'bn_missing' => $this->resource->bnMissing(),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}

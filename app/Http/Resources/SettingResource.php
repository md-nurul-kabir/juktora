<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SettingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $definition = collect(config('site.settings', []))->firstWhere('key', $this->key);
        return [
            "id" => $this->id,
            "key" => $this->key,
            "value" => ($definition['type'] ?? null) === 'image' ? app(MediaService::class)->url($this->value) : $this->value,
            "group" => $this->group,
            "is_public" => $this->is_public,
        ];
    }
}

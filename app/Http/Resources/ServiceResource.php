<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ServiceResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->t('title'),
            'slug' => $this->slug,
            'short_description' => $this->t('short_description'),
            'description' => $this->t('description'),
            'icon' => $this->icon,
            'features' => $this->list('features'),
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}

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
            'type' => $this->type ?? 'service',
            'audience' => $this->t('audience'),
            'own_offer' => $this->t('own_offer'),
            'rent_offer' => $this->t('rent_offer'),
            'subdomain' => $this->subdomain,
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}

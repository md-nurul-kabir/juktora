<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminServiceResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['title', 'short_description', 'description', 'features', 'audience', 'own_offer', 'rent_offer']),
            'slug' => $this->slug,
            'type' => $this->type ?? 'service',
            'subdomain' => $this->subdomain,
            'icon' => $this->icon,
            'is_featured' => (bool) $this->is_featured,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            ...$this->meta(),
        ];
    }
}

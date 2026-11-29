<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminPricingPlanResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['name', 'group', 'audience', 'price_label', 'price_note', 'duration_label', 'features', 'badge', 'cta_label']),
            'slug' => $this->slug,
            'group_key' => $this->group_key,
            'is_highlighted' => (bool) $this->is_highlighted,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            ...$this->meta(),
        ];
    }
}

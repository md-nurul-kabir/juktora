<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class PricingPlanResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->t('name'),
            'slug' => $this->slug,
            'group_key' => $this->group_key,
            'group' => $this->t('group'),
            'audience' => $this->t('audience'),
            'price_label' => $this->t('price_label') ?? __('site.custom_quote'),
            'price_note' => $this->t('price_note'),
            'duration_label' => $this->t('duration_label'),
            'features' => $this->list('features'),
            'badge' => $this->t('badge'),
            'is_highlighted' => (bool) $this->is_highlighted,
            'cta_label' => $this->t('cta_label'),
        ];
    }
}

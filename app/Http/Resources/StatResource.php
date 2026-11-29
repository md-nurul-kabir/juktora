<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class StatResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'label' => $this->t('label'), 'value' => $this->value, 'icon' => $this->icon];
    }
}

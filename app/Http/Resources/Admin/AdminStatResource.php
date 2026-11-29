<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminStatResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['label']),
            'value' => $this->value,
            'icon' => $this->icon,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            ...$this->meta(),
        ];
    }
}

<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminClientResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'logo' => $this->url($this->logo),
            'website' => $this->website,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'bn_missing' => [],
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}

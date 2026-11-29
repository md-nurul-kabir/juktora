<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminProjectCategoryResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['name']),
            'slug' => $this->slug,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            'projects_count' => (int) ($this->projects_count ?? 0),
            ...$this->meta(),
        ];
    }
}

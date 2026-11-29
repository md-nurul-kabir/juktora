<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminTeamMemberResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['name', 'position', 'bio']),
            'photo' => $this->url($this->photo),
            'links' => array_values($this->links ?? []),
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            ...$this->meta(),
        ];
    }
}

<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminFaqResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['question', 'answer']),
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            ...$this->meta(),
        ];
    }
}

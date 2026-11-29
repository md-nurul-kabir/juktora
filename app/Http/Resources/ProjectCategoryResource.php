<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ProjectCategoryResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->t('name'),
            'slug' => $this->slug,
            'projects_count' => (int) ($this->projects_count ?? 0),
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class TeamMemberResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->t('name'),
            'position' => $this->t('position'),
            'bio' => $this->t('bio'),
            'photo' => $this->url($this->photo),
            'links' => array_values($this->links ?? []),
        ];
    }
}

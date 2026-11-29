<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ClientResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'logo' => $this->url($this->logo), 'website' => $this->website];
    }
}

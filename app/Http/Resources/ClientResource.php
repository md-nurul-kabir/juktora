<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\MediaService;

class ClientResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "slug" => $this->slug,
            "logo" => app(MediaService::class)->url($this->logo),
            "website" => $this->website,
            "country" => $this->country,
            "description" => $this->description,
            "sort_order" => $this->sort_order,
        ];
    }
}

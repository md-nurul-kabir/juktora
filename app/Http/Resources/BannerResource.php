<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Resources\Json\JsonResource;

class BannerResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id' => $this->id, 'placement' => $this->placement, 'title' => $this->title, 'image' => app(MediaService::class)->url($this->image), 'link_url' => $this->link_url, 'open_in_new_tab' => $this->open_in_new_tab, 'sort_order' => $this->sort_order, 'is_active' => $this->is_active, 'created_at' => $this->created_at];
    }
}

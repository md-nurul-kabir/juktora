<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Resources\Json\JsonResource;

class CarouselSlideResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id' => $this->id, 'title' => $this->title, 'subtitle' => $this->subtitle, 'image' => app(MediaService::class)->url($this->image), 'link_url' => $this->link_url, 'button_label' => $this->button_label, 'sort_order' => $this->sort_order, 'is_active' => $this->is_active, 'created_at' => $this->created_at];
    }
}

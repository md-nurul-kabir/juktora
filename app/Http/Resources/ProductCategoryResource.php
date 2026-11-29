<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductCategoryResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'slug' => $this->slug, 'description' => $this->description, 'image' => app(MediaService::class)->url($this->image), 'icon' => $this->icon, 'sort_order' => $this->sort_order, 'is_active' => $this->is_active, 'show_in_menu' => $this->show_in_menu, 'is_default' => $this->is_default, 'products_count' => $this->products_count ?? $this->products()->count(), 'created_at' => $this->created_at];
    }
}

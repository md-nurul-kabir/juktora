<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class PostCategoryResource extends JsonResource
{
    public function toArray($request): array
    {
        return ['id' => $this->id, 'name' => $this->name, 'slug' => $this->slug, 'description' => $this->description, 'sort_order' => $this->sort_order, 'is_active' => $this->is_active, 'posts_count' => $this->posts_count ?? $this->posts()->where('status', 'published')->count(), 'created_at' => $this->created_at];
    }
}

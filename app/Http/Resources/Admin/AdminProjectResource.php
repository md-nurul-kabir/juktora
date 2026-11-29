<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

/** Callers must eager-load category, images and services. */
class AdminProjectResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        $cover = $this->images->firstWhere('id', $this->cover_image_id);

        return [
            'id' => $this->id,
            ...$this->both(['title', 'summary', 'description']),
            'slug' => $this->slug,
            'project_category_id' => $this->project_category_id,
            'category' => $this->category ? ['id' => $this->category->id, 'name' => $this->category->getTranslation('name', 'en'), 'slug' => $this->category->slug] : null,
            'client_name' => $this->client_name,
            'link_url' => $this->link_url,
            'tech_stack' => array_values($this->tech_stack ?? []),
            'year' => $this->year,
            'cover_image_id' => $this->cover_image_id,
            'cover' => $cover ? ['url' => $this->url($cover->path), 'thumb_url' => $this->url($cover->thumb_path ?: $cover->path)] : null,
            'images' => AdminProjectImageResource::collection($this->images)->resolve($request),
            'service_ids' => $this->services->pluck('id')->values()->all(),
            'is_featured' => (bool) $this->is_featured,
            'is_active' => (bool) $this->is_active,
            'sort_order' => (int) $this->sort_order,
            ...$this->meta(),
        ];
    }
}

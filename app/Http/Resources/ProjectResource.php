<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

/** Callers must eager-load category, cover, images and services. */
class ProjectResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        $cover = $this->cover ?? $this->images->first();

        return [
            'id' => $this->id,
            'title' => $this->t('title'),
            'slug' => $this->slug,
            'category' => $this->category && $this->category->is_active ? [
                'id' => $this->category->id,
                'name' => $this->category->getTranslation('name', app()->getLocale()),
                'slug' => $this->category->slug,
            ] : null,
            'client_name' => $this->client_name,
            'summary' => $this->t('summary'),
            'description' => $this->t('description'),
            'link_url' => $this->link_url,
            'tech_stack' => array_values($this->tech_stack ?? []),
            'year' => $this->year,
            'cover' => $cover ? ['url' => $this->url($cover->path), 'thumb_url' => $this->url($cover->thumb_path ?: $cover->path)] : null,
            'images' => ProjectImageResource::collection($this->images)->resolve($request),
            'services' => $this->services->where('is_active', true)->values()->map(fn ($service) => [
                'id' => $service->id,
                'title' => $service->getTranslation('title', app()->getLocale()),
                'slug' => $service->slug,
            ])->all(),
            'is_featured' => (bool) $this->is_featured,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class PostResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->t('title'),
            'slug' => $this->slug,
            'excerpt' => $this->t('excerpt'),
            'body' => $this->t('body'),
            'cover_image' => $this->url($this->cover_image),
            'published_at' => $this->published_at?->toIso8601String(),
            'is_featured' => (bool) $this->is_featured,
            'author' => $this->author ? ['name' => $this->author->name] : null,
            'meta_title' => $this->t('meta_title'),
            'meta_description' => $this->t('meta_description'),
        ];
    }
}

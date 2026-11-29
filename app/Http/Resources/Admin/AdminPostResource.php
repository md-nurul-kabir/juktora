<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminPostResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            ...$this->both(['title', 'excerpt', 'body', 'meta_title', 'meta_description']),
            'slug' => $this->slug,
            'status' => $this->status,
            'published_at' => $this->published_at?->toIso8601String(),
            'is_featured' => (bool) $this->is_featured,
            'cover_image' => $this->url($this->cover_image),
            'author' => $this->author ? ['id' => $this->author->id, 'name' => $this->author->name] : null,
            'view_count' => (int) $this->view_count,
            ...$this->meta(),
        ];
    }
}

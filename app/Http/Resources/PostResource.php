<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Services\MediaService;

class PostResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "title" => $this->title,
            "slug" => $this->slug,
            "excerpt" => $this->excerpt,
            "body" => $this->body,
            "cover_image" => app(MediaService::class)->url($this->cover_image),
            "status" => $this->status,
            "is_featured" => $this->is_featured,
            "view_count" => $this->view_count,
            "published_at" => $this->published_at?->toIso8601String(),
            "author" => $this->author ? ['id' => $this->author->id, 'name' => $this->author->name] : null,
            "categories" => PostCategoryResource::collection($this->categories),
            "clients" => ClientResource::collection($this->clients),
            "meta_title" => $this->meta_title,
            "meta_description" => $this->meta_description,
            "created_at" => $this->created_at->toIso8601String(),
        ];
    }
}

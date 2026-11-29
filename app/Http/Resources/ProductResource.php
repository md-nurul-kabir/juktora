<?php

namespace App\Http\Resources;

use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            "id" => $this->id,
            "name" => $this->name,
            "slug" => $this->slug,
            "category" => $this->category ? [
                'id' => $this->category->id,
                'name' => $this->category->name,
                'slug' => $this->category->slug,
            ] : null,
            "subcategory" => $this->subcategory,
            "description" => $this->description,
            "fabrication" => $this->fabrication,
            "gsm_range" => $this->gsm_range,
            "moq" => $this->moq,
            "image" => app(MediaService::class)->url($this->image),
            "is_featured" => $this->is_featured,
            "is_active" => $this->is_active,
            "view_count" => $this->view_count,
            "created_at" => $this->created_at,
        ];
    }
}

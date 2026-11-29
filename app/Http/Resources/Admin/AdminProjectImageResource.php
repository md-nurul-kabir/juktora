<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminProjectImageResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url($this->path),
            'thumb_url' => $this->url($this->thumb_path ?: $this->path),
            ...$this->both(['alt', 'caption']),
            'width' => $this->width,
            'height' => $this->height,
            'sort_order' => (int) $this->sort_order,
        ];
    }
}

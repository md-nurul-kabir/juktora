<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class ProjectImageResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'url' => $this->url($this->path),
            'thumb_url' => $this->url($this->thumb_path ?: $this->path),
            'alt' => $this->t('alt'),
            'caption' => $this->t('caption'),
            'width' => $this->width,
            'height' => $this->height,
        ];
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class SitePageResource extends LocalizedResource
{
    public function toArray(Request $request): array
    {
        return [
            'slug' => $this->slug,
            'title' => $this->t('title'),
            'subtitle' => $this->t('subtitle'),
            'hero_image' => $this->url($this->hero_image),
            'body' => $this->t('body'),
            'sections' => (object) $this->localizedSections(),
            'meta_title' => $this->t('meta_title'),
            'meta_description' => $this->t('meta_description'),
        ];
    }
}

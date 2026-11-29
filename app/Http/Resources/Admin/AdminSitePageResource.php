<?php

namespace App\Http\Resources\Admin;

use Illuminate\Http\Request;

class AdminSitePageResource extends AdminResource
{
    public function toArray(Request $request): array
    {
        $sections = $this->resource->getTranslations('sections');
        $schema = config('site.pages.'.$this->slug, []);
        $normalized = [];
        foreach (['en', 'bn'] as $locale) {
            foreach (array_keys($schema) as $key) {
                $normalized[$locale][$key] = array_values($sections[$locale][$key] ?? []);
            }
            $normalized[$locale] = (object) ($normalized[$locale] ?? []);
        }

        return [
            'id' => $this->id,
            'slug' => $this->slug,
            ...$this->both(['title', 'subtitle', 'body', 'meta_title', 'meta_description']),
            'sections' => $normalized,
            'section_schema' => (object) $schema,
            'hero_image' => $this->url($this->hero_image),
            ...$this->meta(),
        ];
    }
}

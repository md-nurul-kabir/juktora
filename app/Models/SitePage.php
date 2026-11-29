<?php

namespace App\Models;

use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    use HasFactory, Translatable;

    protected $fillable = ['slug', 'title', 'subtitle', 'hero_image', 'body', 'sections', 'meta_title', 'meta_description'];

    public array $translatable = ['title', 'subtitle', 'body', 'sections', 'meta_title', 'meta_description'];

    /** Sections are checked separately (per section) and SEO fields are optional. */
    protected array $bnChecked = ['title', 'subtitle', 'body'];

    /**
     * Sections for a locale: each section falls back to English when the
     * Bengali array for that section is empty.
     */
    public function localizedSections(?string $locale = null): array
    {
        $locale ??= app()->getLocale();
        $all = $this->getTranslations('sections');
        $en = is_array($all['en'] ?? null) ? $all['en'] : [];
        $local = is_array($all[$locale] ?? null) ? $all[$locale] : [];
        $result = [];
        foreach (array_unique([...array_keys($en), ...array_keys($local)]) as $key) {
            $result[$key] = ! empty($local[$key]) ? $local[$key] : ($en[$key] ?? []);
        }

        return $result;
    }
}

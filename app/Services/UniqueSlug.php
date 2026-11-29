<?php

namespace App\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UniqueSlug
{
    public function make(string $value, string $modelClass, ?int $ignoreId = null): string
    {
        $base = Str::slug($value) ?: 'item-'.Str::lower(Str::random(6));
        $slug = $base;
        $suffix = 2;

        while ($modelClass::query()->where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.$suffix++;
        }

        return $slug;
    }
}

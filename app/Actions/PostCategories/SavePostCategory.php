<?php

namespace App\Actions\PostCategories;

use App\Models\PostCategory;
use App\Services\UniqueSlug;

class SavePostCategory
{
    public function create(array $data): PostCategory
    {
        $data['slug'] = $data['slug'] ?? app(UniqueSlug::class)->make($data['name'], PostCategory::class);
        return PostCategory::create($data);
    }

    public function update(PostCategory $category, array $data): PostCategory
    {
        $category->update($data);
        return $category->fresh();
    }
}

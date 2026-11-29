<?php

namespace App\Actions\ProductCategories;

use App\Models\ProductCategory;
use App\Services\MediaService;
use App\Services\UniqueSlug;

class CreateProductCategory
{
    public function handle(array $data): ProductCategory
    {
        if (isset($data['image'])) $data['image'] = app(MediaService::class)->store($data['image'], 'product-categories');
        $data['slug'] = $data['slug'] ?? app(UniqueSlug::class)->make($data['name'], ProductCategory::class);
        unset($data['image_upload']);
        return ProductCategory::create($data);
    }
}

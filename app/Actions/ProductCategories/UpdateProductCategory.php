<?php

namespace App\Actions\ProductCategories;

use App\Models\ProductCategory;
use App\Services\MediaService;

class UpdateProductCategory
{
    public function handle(ProductCategory $category, array $data): ProductCategory
    {
        if (isset($data['image'])) $data['image'] = app(MediaService::class)->replace($category->image, $data['image'], 'product-categories');
        $category->update($data);
        return $category->fresh();
    }
}

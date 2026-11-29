<?php

namespace App\Actions\ProductCategories;

use App\Models\ProductCategory;
use App\Services\MediaService;
use Illuminate\Validation\ValidationException;

class DeleteProductCategory
{
    public function handle(ProductCategory $category): void
    {
        if ($category->is_default) throw ValidationException::withMessages(['category' => ['Default product categories cannot be deleted.']]);
        $count = $category->products()->count();
        if ($count) throw ValidationException::withMessages(['category' => ["Move or delete its {$count} products first."]]);
        app(MediaService::class)->delete($category->image);
        $category->delete();
    }
}

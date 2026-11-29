<?php

namespace App\Actions\Products;

use App\Models\Product;
use App\Services\MediaService;

class DeleteProduct
{
    public function handle(Product $product): void
    {
        app(MediaService::class)->delete($product->image);
        $product->delete();
    }
}

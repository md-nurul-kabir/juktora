<?php

namespace App\Actions\Products;

use App\Data\ProductData;
use App\Models\Product;
use App\Services\HtmlSanitizer;

class UpdateProduct
{
    public function handle(Product $product, ProductData $data, ?string $imagePath = null): Product
    {
        $product->update([
            "name" => $data->name,
            "product_category_id" => $data->product_category_id,
            "subcategory" => $data->subcategory,
            "description" => app(HtmlSanitizer::class)->clean($data->description),
            "fabrication" => $data->fabrication,
            "gsm_range" => $data->gsm_range,
            "is_featured" => $data->is_featured,
            "is_active" => $data->is_active,
            "moq" => $data->moq,
            "sort_order" => $data->sort_order,
            "image" => $imagePath ?? $product->image,
        ]);

        return $product->fresh();
    }
}

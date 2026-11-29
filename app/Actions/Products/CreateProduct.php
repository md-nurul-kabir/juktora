<?php

namespace App\Actions\Products;

use App\Data\ProductData;
use App\Models\Product;
use App\Services\UniqueSlug;
use App\Services\HtmlSanitizer;

class CreateProduct
{
    public function handle(ProductData $data, ?string $imagePath = null, ?string $slug = null): Product
    {
        return Product::create([
            "name" => $data->name,
            "slug" => $slug ?? app(UniqueSlug::class)->make($data->name, Product::class),
            "product_category_id" => $data->product_category_id,
            "subcategory" => $data->subcategory,
            "description" => app(HtmlSanitizer::class)->clean($data->description),
            "fabrication" => $data->fabrication,
            "gsm_range" => $data->gsm_range,
            "is_featured" => $data->is_featured,
            "is_active" => $data->is_active,
            "moq" => $data->moq,
            "sort_order" => $data->sort_order,
            "image" => $imagePath,
        ]);
    }

}

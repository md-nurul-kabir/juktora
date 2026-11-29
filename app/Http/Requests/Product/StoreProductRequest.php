<?php

namespace App\Http\Requests\Product;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can("manage", \App\Models\Product::class);
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "string", "max:255"],
            "slug" => ["nullable", "string", "regex:/^[a-z0-9-]+$/", "unique:products,slug"],
            "product_category_id" => ["required", "integer", "exists:product_categories,id"],
            "subcategory" => ["nullable", "string", "max:255"],
            "description" => ["nullable", "string"],
            "fabrication" => ["nullable", "string", "max:255"],
            "gsm_range" => ["nullable", "string", "max:100"],
            "is_featured" => ["sometimes", "boolean"],
            "moq" => ["nullable", "string", "max:255"],
            "is_active" => ["sometimes", "boolean"],
            "sort_order" => ["sometimes", "integer", "min:0"],
            "image" => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "max:4096"],
        ];
    }
}

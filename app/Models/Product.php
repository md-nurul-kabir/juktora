<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        "name",
        "slug",
        "product_category_id",
        "subcategory",
        "description",
        "fabrication",
        "gsm_range",
        "image",
        "is_featured",
        "is_active",
        "view_count",
        "moq",
        "sort_order",
    ];

    protected function casts(): array
    {
        return [
            "is_featured" => "boolean",
            "is_active" => "boolean",
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProductCategory::class, 'product_category_id');
    }
}

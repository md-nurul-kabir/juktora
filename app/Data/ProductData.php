<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class ProductData extends Data
{
    public function __construct(
        #[Required]
        public string $name,

        public int $product_category_id,

        #[Required]
        public string $subcategory,

        public ?string $description,
        public ?string $fabrication,
        public ?string $gsm_range,
        public ?string $moq = null,
        public bool $is_featured = false,
        public bool $is_active = true,
        public int $sort_order = 0,
    ) {}
}

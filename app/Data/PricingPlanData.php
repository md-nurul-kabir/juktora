<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class PricingPlanData extends Data
{
    public function __construct(
        public array|Optional $name,
        public string|null|Optional $slug,
        public string|null|Optional $group_key,
        public array|Optional $group,
        public array|Optional $audience,
        public array|Optional $price_label,
        public array|Optional $price_note,
        public array|Optional $duration_label,
        public array|Optional $features,
        public array|Optional $badge,
        public bool|Optional $is_highlighted,
        public array|Optional $cta_label,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

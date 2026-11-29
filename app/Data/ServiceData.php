<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ServiceData extends Data
{
    public function __construct(
        public array|Optional $title,
        public string|null|Optional $slug,
        public array|Optional $short_description,
        public array|Optional $description,
        public string|null|Optional $icon,
        public array|Optional $features,
        public bool|Optional $is_featured,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

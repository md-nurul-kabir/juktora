<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class StatData extends Data
{
    public function __construct(
        public array|Optional $label,
        public string|Optional $value,
        public string|null|Optional $icon,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ProjectCategoryData extends Data
{
    public function __construct(
        public array|Optional $name,
        public string|null|Optional $slug,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

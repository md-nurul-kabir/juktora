<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ClientData extends Data
{
    public function __construct(
        public string|Optional $name,
        public string|null|Optional $website,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

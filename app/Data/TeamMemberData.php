<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class TeamMemberData extends Data
{
    public function __construct(
        public array|Optional $name,
        public array|Optional $position,
        public array|Optional $bio,
        public array|Optional $links,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class FaqData extends Data
{
    public function __construct(
        public array|Optional $question,
        public array|Optional $answer,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

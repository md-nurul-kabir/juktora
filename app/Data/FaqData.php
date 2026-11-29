<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class FaqData extends Data
{
    public function __construct(
        #[Required]
        public string $question,

        #[Required]
        public string $answer,

        public int $sort_order = 0,
        public bool $is_published = true,
    ) {}
}

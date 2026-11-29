<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;

class ClientData extends Data
{
    public function __construct(
        #[Required]
        public string $name,

        public ?string $website,
        public ?string $country,
        public ?string $description,
        public ?int $sort_order = null,
    ) {}
}

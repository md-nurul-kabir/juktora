<?php

namespace App\Data;

use Spatie\LaravelData\Attributes\Validation\Enum;
use Spatie\LaravelData\Attributes\Validation\Max;
use Spatie\LaravelData\Attributes\Validation\Required;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class PostData extends Data
{
    public function __construct(
        #[Required, Max(255)]
        public string $title,

        #[Required]
        public string $body,

        public ?string $excerpt,

        public string $status,

        /** @var array<int>|Optional */
        public array|Optional $client_ids,

        /** @var array<int>|Optional */
        public array|Optional $category_ids,

        public bool $is_featured = false,
        public ?string $meta_title = null,
        public ?string $meta_description = null,
        public ?string $slug = null,
    ) {}
}

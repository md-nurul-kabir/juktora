<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class PostData extends Data
{
    public function __construct(
        public array|Optional $title,
        public string|null|Optional $slug,
        public array|Optional $excerpt,
        public array|Optional $body,
        public string|Optional $status,
        public string|null|Optional $published_at,
        public bool|Optional $is_featured,
        public array|Optional $meta_title,
        public array|Optional $meta_description,
    ) {}
}

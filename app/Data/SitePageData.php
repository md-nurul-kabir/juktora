<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class SitePageData extends Data
{
    public function __construct(
        public array|Optional $title,
        public array|Optional $subtitle,
        public array|Optional $body,
        public array|Optional $sections,
        public array|Optional $meta_title,
        public array|Optional $meta_description,
    ) {}
}

<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ProjectImageData extends Data
{
    public function __construct(
        public array|Optional $alt,
        public array|Optional $caption,
    ) {}
}

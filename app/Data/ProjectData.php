<?php

namespace App\Data;

use Spatie\LaravelData\Data;
use Spatie\LaravelData\Optional;

class ProjectData extends Data
{
    public function __construct(
        public array|Optional $title,
        public string|null|Optional $slug,
        public int|null|Optional $project_category_id,
        public string|null|Optional $client_name,
        public array|Optional $summary,
        public array|Optional $description,
        public string|null|Optional $link_url,
        public array|Optional $tech_stack,
        public int|null|Optional $year,
        public array|Optional $service_ids,
        public bool|Optional $is_featured,
        public bool|Optional $is_active,
        public int|Optional $sort_order,
    ) {}
}

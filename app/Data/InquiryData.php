<?php

namespace App\Data;

use Spatie\LaravelData\Data;

class InquiryData extends Data
{
    public function __construct(
        public string $name,
        public string $email,
        public ?string $phone,
        public ?string $company,
        public ?string $service,
        public ?string $plan,
        public ?string $budget,
        public ?string $timeline,
        public string $message,
        public ?string $source_page,
        public string $locale,
        public ?string $ip_address,
        public ?string $user_agent,
    ) {}

    public function isProjectBrief(): bool
    {
        return (bool) ($this->service || $this->plan || $this->budget || $this->timeline);
    }
}

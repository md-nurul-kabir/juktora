<?php

namespace App\Actions\Faqs;

use App\Actions\Shared\SaveRecord;
use App\Data\FaqData;
use App\Models\Faq;

class CreateFaq
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(FaqData $data): Faq
    {
        return $this->save->handle(new Faq, $data);
    }
}

<?php

namespace App\Actions\Faqs;

use App\Actions\Shared\SaveRecord;
use App\Data\FaqData;
use App\Models\Faq;

class UpdateFaq
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(Faq $faq, FaqData $data): Faq
    {
        return $this->save->handle($faq, $data);
    }
}

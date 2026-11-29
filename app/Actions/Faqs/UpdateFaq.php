<?php

namespace App\Actions\Faqs;

use App\Data\FaqData;
use App\Models\Faq;

class UpdateFaq
{
    public function handle(Faq $faq, FaqData $data): Faq
    {
        $faq->update([
            "question" => $data->question,
            "answer" => $data->answer,
            "sort_order" => $data->sort_order,
            "is_published" => $data->is_published,
        ]);

        return $faq->fresh();
    }
}

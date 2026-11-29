<?php

namespace App\Actions\Faqs;

use App\Data\FaqData;
use App\Models\Faq;

class CreateFaq
{
    public function handle(FaqData $data): Faq
    {
        return Faq::create([
            "question" => $data->question,
            "answer" => $data->answer,
            "sort_order" => $data->sort_order,
            "is_published" => $data->is_published,
        ]);
    }
}

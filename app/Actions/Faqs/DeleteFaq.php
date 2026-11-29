<?php

namespace App\Actions\Faqs;

use App\Models\Faq;

class DeleteFaq
{
    public function handle(Faq $faq): void
    {
        $faq->delete();
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Data\FaqData;
use App\Models\Faq;
use App\Support\Localized;

class FaqRequest extends AdminRequest
{
    protected function model(): string
    {
        return Faq::class;
    }

    protected function dataClass(): string
    {
        return FaqData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('question', required: true, max: 255),
            ...Localized::text('answer', required: true, max: 3000),
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'question' => fn () => $this->text('question'),
            'answer' => fn () => $this->text('answer'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

<?php

namespace App\Http\Requests\Faq;

use Illuminate\Foundation\Http\FormRequest;

class UpdateFaqRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can("manage", \App\Models\Faq::class);
    }

    public function rules(): array
    {
        return [
            "question" => ["required", "string", "max:500"],
            "answer" => ["required", "string"],
            "sort_order" => ["sometimes", "integer"],
            "is_published" => ["sometimes", "boolean"],
        ];
    }
}

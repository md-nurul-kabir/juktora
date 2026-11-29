<?php

namespace App\Http\Requests\Admin;

use App\Models\Inquiry;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class InquiryUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', Inquiry::class);
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', Rule::in(config('site.inquiry.statuses'))],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use App\Data\StatData;
use App\Models\Stat;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class StatRequest extends AdminRequest
{
    protected function model(): string
    {
        return Stat::class;
    }

    protected function dataClass(): string
    {
        return StatData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('label', required: true, max: 60),
            'value' => ['required', 'string', 'max:40'],
            'icon' => ['nullable', Rule::in(config('site.icons'))],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'label' => fn () => $this->text('label'),
            'value' => fn () => trim((string) $this->input('value')),
            'icon' => fn () => $this->nullableString('icon'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

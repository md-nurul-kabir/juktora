<?php

namespace App\Http\Requests\Admin;

use App\Data\PricingPlanData;
use App\Models\PricingPlan;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class PricingPlanRequest extends AdminRequest
{
    protected function model(): string
    {
        return PricingPlan::class;
    }

    protected function dataClass(): string
    {
        return PricingPlanData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('name', required: true, max: 100),
            ...Localized::text('group', max: 60),
            ...Localized::text('audience', max: 200),
            ...Localized::text('price_label', max: 60),
            ...Localized::text('price_note', max: 120),
            ...Localized::text('duration_label', max: 60),
            ...Localized::list('features', maxItems: 12, maxLength: 120),
            ...Localized::text('badge', max: 40),
            ...Localized::text('cta_label', max: 40),
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash:ascii', Rule::unique('pricing_plans', 'slug')->ignore($this->route('pricing_plan'))],
            'group_key' => ['nullable', 'string', 'max:60', 'alpha_dash:ascii'],
            'is_highlighted' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        $text = fn (string $f) => fn () => $this->text($f);

        return [
            'name' => $text('name'),
            'slug' => fn () => $this->nullableString('slug'),
            'group_key' => fn () => $this->nullableString('group_key'),
            'group' => $text('group'),
            'audience' => $text('audience'),
            'price_label' => $text('price_label'),
            'price_note' => $text('price_note'),
            'duration_label' => $text('duration_label'),
            'features' => fn () => Localized::cleanList($this->input('features'), 12, 120),
            'badge' => $text('badge'),
            'is_highlighted' => fn () => $this->boolean('is_highlighted'),
            'cta_label' => $text('cta_label'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

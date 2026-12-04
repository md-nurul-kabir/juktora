<?php

namespace App\Http\Requests\Admin;

use App\Data\ServiceData;
use App\Models\Service;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class ServiceRequest extends AdminRequest
{
    protected function model(): string
    {
        return Service::class;
    }

    protected function dataClass(): string
    {
        return ServiceData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('title', required: true, max: 150),
            ...Localized::text('short_description', max: 300),
            ...Localized::text('description', max: 20000),
            ...Localized::list('features', maxItems: 8, maxLength: 100),
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash:ascii', Rule::unique('services', 'slug')->ignore($this->route('service'))],
            'icon' => ['nullable', Rule::in(config('site.icons'))],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
            'type' => [Rule::in(['service', 'sector'])],
            ...Localized::text('audience', max: 200),
            ...Localized::text('own_offer', max: 400),
            ...Localized::text('rent_offer', max: 400),
            'subdomain' => ['nullable', 'string', 'max:40', 'alpha_dash:ascii'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'title' => fn () => $this->text('title'),
            'slug' => fn () => $this->nullableString('slug'),
            'short_description' => fn () => $this->text('short_description'),
            'description' => fn () => $this->html('description'),
            'icon' => fn () => $this->nullableString('icon'),
            'features' => fn () => Localized::cleanList($this->input('features'), 8, 100),
            'is_featured' => fn () => $this->boolean('is_featured'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
            'type' => fn () => $this->input('type') ?: 'service',
            'audience' => fn () => $this->text('audience'),
            'own_offer' => fn () => $this->text('own_offer'),
            'rent_offer' => fn () => $this->text('rent_offer'),
            'subdomain' => fn () => $this->nullableString('subdomain'),
        ];
    }
}

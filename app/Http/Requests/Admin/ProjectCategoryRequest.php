<?php

namespace App\Http\Requests\Admin;

use App\Data\ProjectCategoryData;
use App\Models\ProjectCategory;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class ProjectCategoryRequest extends AdminRequest
{
    protected function model(): string
    {
        return ProjectCategory::class;
    }

    protected function dataClass(): string
    {
        return ProjectCategoryData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('name', required: true, max: 100),
            'slug' => ['nullable', 'string', 'max:120', 'alpha_dash:ascii', Rule::unique('project_categories', 'slug')->ignore($this->route('project_category'))],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'name' => fn () => $this->text('name'),
            'slug' => fn () => $this->nullableString('slug'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

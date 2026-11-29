<?php

namespace App\Http\Requests\Admin;

use App\Data\ProjectData;
use App\Models\Project;
use App\Rules\SafeUrl;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class ProjectRequest extends AdminRequest
{
    protected function model(): string
    {
        return Project::class;
    }

    protected function dataClass(): string
    {
        return ProjectData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('title', required: true, max: 150),
            ...Localized::text('summary', max: 300),
            ...Localized::text('description', max: 30000),
            'slug' => ['nullable', 'string', 'max:160', 'alpha_dash:ascii', Rule::unique('projects', 'slug')->ignore($this->route('project'))],
            'project_category_id' => ['nullable', 'integer', Rule::exists('project_categories', 'id')],
            'client_name' => ['nullable', 'string', 'max:150'],
            'link_url' => ['nullable', 'string', 'max:500', new SafeUrl],
            'tech_stack' => ['nullable', 'array', 'max:12'],
            'tech_stack.*' => ['nullable', 'string', 'max:40'],
            'year' => ['nullable', 'integer', 'min:1990', 'max:'.(now()->year + 1)],
            'service_ids' => ['nullable', 'array'],
            'service_ids.*' => ['integer', Rule::exists('services', 'id')],
            'is_featured' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'title' => fn () => $this->text('title'),
            'slug' => fn () => $this->nullableString('slug'),
            'project_category_id' => fn () => $this->filled('project_category_id') ? (int) $this->input('project_category_id') : null,
            'client_name' => fn () => $this->nullableString('client_name'),
            'summary' => fn () => $this->text('summary'),
            'description' => fn () => $this->html('description'),
            'link_url' => fn () => $this->nullableString('link_url'),
            'tech_stack' => fn () => Localized::uniqueList($this->input('tech_stack', []), 12, 40),
            'year' => fn () => $this->filled('year') ? (int) $this->input('year') : null,
            'service_ids' => fn () => array_values(array_unique(array_map('intval', (array) $this->input('service_ids', [])))),
            'is_featured' => fn () => $this->boolean('is_featured'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

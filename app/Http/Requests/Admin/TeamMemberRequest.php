<?php

namespace App\Http\Requests\Admin;

use App\Data\TeamMemberData;
use App\Models\TeamMember;
use App\Rules\SafeUrl;
use App\Rules\ValidImage;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class TeamMemberRequest extends AdminRequest
{
    protected function model(): string
    {
        return TeamMember::class;
    }

    protected function dataClass(): string
    {
        return TeamMemberData::class;
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('name', required: true, max: 100),
            ...Localized::text('position', required: true, max: 100),
            ...Localized::text('bio', max: 1000),
            'photo' => ['nullable', 'file', new ValidImage],
            'remove_photo' => ['boolean'],
            'links' => ['nullable', 'array', 'max:5'],
            'links.*.type' => ['required', Rule::in(config('site.team_link_types'))],
            'links.*.url' => ['required', 'string', 'max:500', new SafeUrl(allowMailto: true)],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'name' => fn () => $this->text('name'),
            'position' => fn () => $this->text('position'),
            'bio' => fn () => $this->text('bio'),
            'links' => fn () => collect($this->input('links', []))
                ->map(fn ($link) => ['type' => $link['type'], 'url' => trim($link['url'])])
                ->unique(fn ($link) => $link['type'].$link['url'])->values()->all(),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

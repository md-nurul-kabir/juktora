<?php

namespace App\Http\Requests\Admin;

use App\Data\SitePageData;
use App\Models\SitePage;
use App\Support\Localized;
use Illuminate\Validation\Rule;

class SitePageRequest extends AdminRequest
{
    protected function model(): string
    {
        return SitePage::class;
    }

    protected function dataClass(): string
    {
        return SitePageData::class;
    }

    public function isUpdate(): bool
    {
        return true;
    }

    /** Section keys allowed for the page in the route, with max items. */
    public function sectionSchema(): array
    {
        return config('site.pages.'.$this->route('slug'), []);
    }

    protected function baseRules(): array
    {
        $rules = [
            ...Localized::text('title', required: true, max: 150),
            ...Localized::text('subtitle', max: 300),
            ...Localized::text('body', max: 50000),
            ...Localized::text('meta_title', max: 70),
            ...Localized::text('meta_description', max: 300),
            'sections' => ['nullable', 'array:'.implode(',', Localized::locales())],
        ];
        foreach (Localized::locales() as $locale) {
            $rules["sections.$locale"] = ['nullable', 'array:'.implode(',', array_keys($this->sectionSchema()))];
            foreach ($this->sectionSchema() as $key => $max) {
                $rules["sections.$locale.$key"] = ['nullable', 'array', "max:$max"];
                $rules["sections.$locale.$key.*.title"] = ['nullable', 'string', 'max:120'];
                $rules["sections.$locale.$key.*.text"] = ['nullable', 'string', 'max:600'];
                $rules["sections.$locale.$key.*.icon"] = ['nullable', Rule::in(config('site.icons'))];
                $rules["sections.$locale.$key.*.service_slug"] = ['nullable', 'string', 'max:160'];
            }
        }

        return $rules;
    }

    protected function normalizers(): array
    {
        return [
            'title' => fn () => $this->text('title'),
            'subtitle' => fn () => $this->text('subtitle'),
            'body' => fn () => $this->html('body'),
            'meta_title' => fn () => $this->text('meta_title'),
            'meta_description' => fn () => $this->text('meta_description'),
            'sections' => fn () => $this->cleanSections(),
        ];
    }

    private function cleanSections(): array
    {
        $out = [];
        foreach (Localized::locales() as $locale) {
            foreach ($this->sectionSchema() as $key => $max) {
                $rows = [];
                foreach ((array) $this->input("sections.$locale.$key", []) as $row) {
                    $row = [
                        'title' => trim((string) ($row['title'] ?? '')),
                        'text' => trim((string) ($row['text'] ?? '')),
                        'icon' => ($row['icon'] ?? null) ?: null,
                        'service_slug' => ($row['service_slug'] ?? null) ?: null,
                    ];
                    if ($row['title'] !== '' || $row['text'] !== '') {
                        $rows[] = $row;
                    }
                }
                $out[$locale][$key] = array_slice($rows, 0, $max);
            }
        }

        return $out;
    }
}

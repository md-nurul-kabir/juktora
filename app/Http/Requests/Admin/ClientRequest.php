<?php

namespace App\Http\Requests\Admin;

use App\Data\ClientData;
use App\Models\Client;
use App\Rules\SafeUrl;
use App\Rules\ValidImage;

class ClientRequest extends AdminRequest
{
    protected function model(): string
    {
        return Client::class;
    }

    protected function dataClass(): string
    {
        return ClientData::class;
    }

    protected function baseRules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:500', new SafeUrl],
            'logo' => ['nullable', 'file', new ValidImage],
            'remove_logo' => ['boolean'],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'name' => fn () => trim((string) $this->input('name')),
            'website' => fn () => $this->nullableString('website'),
            'is_active' => fn () => $this->has('is_active') ? $this->boolean('is_active') : true,
            'sort_order' => fn () => (int) $this->input('sort_order', 0),
        ];
    }
}

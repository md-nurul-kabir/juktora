<?php

namespace App\Http\Requests\Admin;

use App\Data\PostData;
use App\Models\Post;
use App\Rules\ValidImage;
use App\Support\Localized;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class PostRequest extends AdminRequest
{
    protected function model(): string
    {
        return Post::class;
    }

    protected function dataClass(): string
    {
        return PostData::class;
    }

    public function authorize(): bool
    {
        return $this->isUpdate()
            ? Gate::allows('update', $this->route('post'))
            : Gate::allows('create', Post::class);
    }

    protected function baseRules(): array
    {
        return [
            ...Localized::text('title', required: true, max: 200),
            ...Localized::text('excerpt', max: 500),
            ...Localized::text('body', required: true, max: 100000),
            ...Localized::text('meta_title', max: 70),
            ...Localized::text('meta_description', max: 300),
            'slug' => ['nullable', 'string', 'max:200', 'alpha_dash:ascii', Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            'status' => ['required', Rule::in(['draft', 'published'])],
            'published_at' => ['nullable', 'date'],
            'is_featured' => ['boolean'],
            'cover_image' => ['nullable', 'file', new ValidImage],
            'remove_cover_image' => ['boolean'],
        ];
    }

    protected function normalizers(): array
    {
        return [
            'title' => fn () => $this->text('title'),
            'slug' => fn () => $this->nullableString('slug'),
            'excerpt' => fn () => $this->text('excerpt'),
            'body' => fn () => $this->html('body'),
            'status' => fn () => $this->input('status', 'draft'),
            'published_at' => fn () => $this->nullableString('published_at'),
            'is_featured' => fn () => $this->boolean('is_featured'),
            'meta_title' => fn () => $this->text('meta_title'),
            'meta_description' => fn () => $this->text('meta_description'),
        ];
    }
}

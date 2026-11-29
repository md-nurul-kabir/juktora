<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can("update", $this->route("post"));
    }

    public function rules(): array
    {
        return [
            "title" => ["required", "string", "max:255"],
            "slug" => ["nullable", "string", "regex:/^[a-z0-9-]+$/", Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            "excerpt" => ["nullable", "string", "max:500"],
            "body" => ["required", "string"],
            "status" => ["required", "in:draft,published"],
            "client_ids" => ["sometimes", "array"],
            "client_ids.*" => ["integer", "exists:clients,id"],
            "category_ids" => ["sometimes", "array"],
            "category_ids.*" => ["integer", "exists:post_categories,id"],
            "is_featured" => ["sometimes", "boolean"],
            "meta_title" => ["nullable", "string", "max:255"],
            "meta_description" => ["nullable", "string", "max:300"],
            "cover_image" => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "max:4096"],
        ];
    }
}

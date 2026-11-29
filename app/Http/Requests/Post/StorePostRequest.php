<?php

namespace App\Http\Requests\Post;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can("create", \App\Models\Post::class);
    }

    public function rules(): array
    {
        return [
            "title" => ["required", "string", "max:255"],
            "slug" => ["nullable", "string", "regex:/^[a-z0-9-]+$/", "unique:posts,slug"],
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

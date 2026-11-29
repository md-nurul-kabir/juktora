<?php

namespace App\Http\Requests\PostCategory;

use App\Models\PostCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePostCategoryRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('manage', PostCategory::class); }
    public function rules(): array { return ['name' => ['required', 'string', 'max:100'], 'slug' => ['nullable', 'regex:/^[a-z0-9-]+$/', Rule::unique('post_categories', 'slug')->ignore($this->route('post_category'))], 'description' => ['nullable', 'string'], 'sort_order' => ['sometimes', 'integer', 'min:0'], 'is_active' => ['sometimes', 'boolean']]; }
}

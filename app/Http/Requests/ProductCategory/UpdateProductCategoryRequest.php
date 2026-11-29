<?php

namespace App\Http\Requests\ProductCategory;

use App\Models\ProductCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductCategoryRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()->can('manage', ProductCategory::class); }
    public function rules(): array
    {
        return ['name' => ['required', 'string', 'max:100'], 'slug' => ['nullable', 'regex:/^[a-z0-9-]+$/', Rule::unique('product_categories', 'slug')->ignore($this->route('product_category'))], 'description' => ['nullable', 'string'], 'icon' => ['nullable', Rule::in(config('site.icons'))], 'sort_order' => ['sometimes', 'integer', 'min:0'], 'is_active' => ['sometimes', 'boolean'], 'show_in_menu' => ['sometimes', 'boolean'], 'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']];
    }
}

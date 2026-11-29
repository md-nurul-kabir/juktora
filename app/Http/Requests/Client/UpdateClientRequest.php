<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can("manage", \App\Models\Client::class);
    }

    public function rules(): array
    {
        return [
            "name" => ["required", "string", "max:255"],
            "website" => ["nullable", "url", "max:255"],
            "country" => ["nullable", "string", "max:100"],
            "description" => ["nullable", "string"],
            "logo" => ["nullable", "image", "mimes:jpg,jpeg,png,webp", "max:4096"],
            "sort_order" => ["sometimes", "integer", "min:0"],
        ];
    }
}

<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

/** Authorisation happens in the controller (model depends on the route). */
class ReorderRequest extends FormRequest
{
    public function rules(): array
    {
        return ['ids' => ['required', 'array', 'min:1', 'max:500'], 'ids.*' => ['integer', 'distinct']];
    }
}

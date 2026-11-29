<?php

namespace App\Http\Requests\Admin;

use App\Data\ProjectImageData;
use App\Support\Localized;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class ProjectImageUpdateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('project'));
    }

    public function rules(): array
    {
        return [...Localized::text('alt', max: 200), ...Localized::text('caption', max: 300)];
    }

    public function toData(): ProjectImageData
    {
        $values = [];
        foreach (['alt', 'caption'] as $field) {
            if ($this->has($field)) {
                $values[$field] = Localized::clean($this->input($field));
            }
        }

        return ProjectImageData::from($values);
    }
}

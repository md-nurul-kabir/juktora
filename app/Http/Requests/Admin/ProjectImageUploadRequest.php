<?php

namespace App\Http\Requests\Admin;

use App\Models\Project;
use App\Rules\ValidImage;
use App\Support\Localized;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

/** One image per request, so batch size never hits post_max_size / max_file_uploads. */
class ProjectImageUploadRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Gate::allows('update', $this->route('project'));
    }

    public function rules(): array
    {
        return [
            'image' => ['required', 'file', new ValidImage],
            ...Localized::text('alt', max: 200),
            ...Localized::text('caption', max: 300),
        ];
    }

    public function after(): array
    {
        return [function ($validator) {
            /** @var Project $project */
            $project = $this->route('project');
            if ($project && $project->images()->count() >= (int) config('site.media.max_project_images')) {
                $validator->errors()->add('image', __('media.max_images', ['max' => config('site.media.max_project_images')]));
            }
        }];
    }
}

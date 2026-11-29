<?php

namespace App\Actions\Projects;

use App\Models\Project;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;

class DeleteProject
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(Project $project): void
    {
        $files = $project->images()->get()->flatMap(fn ($image) => [$image->path, $image->thumb_path])->filter()->all();

        DB::transaction(function () use ($project) {
            $project->forceFill(['cover_image_id' => null])->save();
            $project->images()->delete();
            $project->delete();
        });

        // Files are removed only after the database delete succeeded.
        $this->media->delete(...$files);
    }
}

<?php

namespace App\Actions\Projects;

use App\Models\ProjectImage;
use App\Services\MediaService;
use Illuminate\Support\Facades\DB;

class DeleteProjectImage
{
    public function __construct(private readonly MediaService $media) {}

    /** Deleting the cover promotes the next image (or clears the cover). */
    public function handle(ProjectImage $image): void
    {
        $project = $image->project;
        $files = [$image->path, $image->thumb_path];

        DB::transaction(function () use ($image, $project) {
            $wasCover = $project->cover_image_id === $image->id;
            if ($wasCover) {
                $project->forceFill(['cover_image_id' => null])->save();
            }
            $image->delete();
            if ($wasCover) {
                $next = $project->images()->first();
                $project->forceFill(['cover_image_id' => $next?->id])->save();
            }
        });

        $this->media->delete(...$files);
    }
}

<?php

namespace App\Actions\Projects;

use App\Models\Project;
use App\Models\ProjectImage;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class AddProjectImage
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(Project $project, UploadedFile $file, array $alt = [], array $caption = []): ProjectImage
    {
        $stored = $this->media->storeImage($file, "projects/{$project->id}", thumbnail: true);

        try {
            return DB::transaction(function () use ($project, $stored, $alt, $caption) {
                $image = $project->images()->create([
                    'path' => $stored['path'],
                    'thumb_path' => $stored['thumb_path'],
                    'width' => $stored['width'],
                    'height' => $stored['height'],
                    'alt' => $alt ?: null,
                    'caption' => $caption ?: null,
                    'sort_order' => (int) $project->images()->max('sort_order') + 1,
                ]);
                if (! $project->cover_image_id) {
                    $project->forceFill(['cover_image_id' => $image->id])->save();
                }

                return $image;
            });
        } catch (Throwable $e) {
            $this->media->delete($stored['path'], $stored['thumb_path']); // no orphan files on DB failure

            throw $e;
        }
    }
}

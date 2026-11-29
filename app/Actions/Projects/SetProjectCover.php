<?php

namespace App\Actions\Projects;

use App\Models\Project;
use App\Models\ProjectImage;

class SetProjectCover
{
    public function handle(Project $project, ProjectImage $image): Project
    {
        abort_unless($image->project_id === $project->id, 404);
        $project->forceFill(['cover_image_id' => $image->id])->save();

        return $project;
    }
}

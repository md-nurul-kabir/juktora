<?php

namespace App\Actions\Projects;

use App\Data\ProjectImageData;
use App\Models\ProjectImage;

class UpdateProjectImage
{
    public function handle(ProjectImage $image, ProjectImageData $data): ProjectImage
    {
        $image->fill($data->toArray())->save();

        return $image;
    }
}

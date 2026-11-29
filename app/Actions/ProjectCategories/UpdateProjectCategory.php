<?php

namespace App\Actions\ProjectCategories;

use App\Actions\Shared\SaveRecord;
use App\Data\ProjectCategoryData;
use App\Models\ProjectCategory;

class UpdateProjectCategory
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(ProjectCategory $category, ProjectCategoryData $data): ProjectCategory
    {
        return $this->save->handle($category, $data, 'name');
    }
}

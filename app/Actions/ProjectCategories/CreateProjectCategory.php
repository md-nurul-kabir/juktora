<?php

namespace App\Actions\ProjectCategories;

use App\Actions\Shared\SaveRecord;
use App\Data\ProjectCategoryData;
use App\Models\ProjectCategory;

class CreateProjectCategory
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(ProjectCategoryData $data): ProjectCategory
    {
        return $this->save->handle(new ProjectCategory, $data, 'name');
    }
}

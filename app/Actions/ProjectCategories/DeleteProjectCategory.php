<?php

namespace App\Actions\ProjectCategories;

use App\Models\Project;
use App\Models\ProjectCategory;
use Illuminate\Support\Facades\DB;

class DeleteProjectCategory
{
    /** Projects keep existing with a null category. */
    public function handle(ProjectCategory $category): void
    {
        DB::transaction(function () use ($category) {
            Project::where('project_category_id', $category->id)->update(['project_category_id' => null]);
            $category->delete();
        });
    }
}

<?php

namespace App\Actions\Projects;

use App\Actions\Shared\SaveRecord;
use App\Data\ProjectData;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class UpdateProject
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(Project $project, ProjectData $data): Project
    {
        return DB::transaction(function () use ($project, $data) {
            $this->save->handle($project, $data, 'title', except: ['service_ids']);
            $values = $data->toArray();
            if (array_key_exists('service_ids', $values)) {
                $project->services()->sync($values['service_ids']);
            }

            return $project;
        });
    }
}

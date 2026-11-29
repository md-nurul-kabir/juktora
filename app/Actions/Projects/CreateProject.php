<?php

namespace App\Actions\Projects;

use App\Actions\Shared\SaveRecord;
use App\Data\ProjectData;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class CreateProject
{
    public function __construct(private readonly SaveRecord $save) {}

    public function handle(ProjectData $data): Project
    {
        return DB::transaction(function () use ($data) {
            /** @var Project $project */
            $project = $this->save->handle(new Project, $data, 'title', except: ['service_ids']);
            $project->services()->sync($data->toArray()['service_ids'] ?? []);

            return $project;
        });
    }
}

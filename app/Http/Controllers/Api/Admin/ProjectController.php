<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Projects\CreateProject;
use App\Actions\Projects\DeleteProject;
use App\Actions\Projects\UpdateProject;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\ProjectRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Resources\Admin\AdminProjectResource;
use App\Models\Project;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectController extends AdminController
{
    private const WITH = ['category', 'images', 'services'];

    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Project::class);
        $query = $this->filtered(Project::query()->with(self::WITH), $request, ['title', 'summary'])
            ->when($request->filled('category'), fn ($q) => $q->where('project_category_id', $request->integer('category')))
            ->when($request->filled('featured'), fn ($q) => $q->where('is_featured', $request->boolean('featured')))
            ->ordered();

        return ApiResponse::paginated(AdminProjectResource::collection($query->paginate($this->perPage($request))), 'Projects retrieved successfully.');
    }

    public function store(ProjectRequest $request, CreateProject $action): JsonResponse
    {
        return ApiResponse::success(new AdminProjectResource($action->handle($request->toData())->load(self::WITH)), 'Project created successfully.', 201);
    }

    public function show(Project $project): JsonResponse
    {
        $this->authorize('view', $project);

        return ApiResponse::success(new AdminProjectResource($project->load(self::WITH)), 'Project retrieved successfully.');
    }

    public function update(ProjectRequest $request, Project $project, UpdateProject $action): JsonResponse
    {
        return ApiResponse::success(new AdminProjectResource($action->handle($project, $request->toData())->refresh()->load(self::WITH)), 'Project updated successfully.');
    }

    public function destroy(Project $project, DeleteProject $action): JsonResponse
    {
        $this->authorize('delete', $project);
        $action->handle($project);

        return ApiResponse::success(message: 'Project deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, Project::class);
    }
}

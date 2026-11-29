<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\ProjectCategories\CreateProjectCategory;
use App\Actions\ProjectCategories\DeleteProjectCategory;
use App\Actions\ProjectCategories\UpdateProjectCategory;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\ProjectCategoryRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Resources\Admin\AdminProjectCategoryResource;
use App\Models\ProjectCategory;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProjectCategoryController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', ProjectCategory::class);
        $query = $this->filtered(ProjectCategory::query()->withCount('projects'), $request, ['name'])->ordered();

        return ApiResponse::paginated(AdminProjectCategoryResource::collection($query->paginate($this->perPage($request))), 'Records retrieved successfully.');
    }

    public function store(ProjectCategoryRequest $request, CreateProjectCategory $action): JsonResponse
    {
        return ApiResponse::success(new AdminProjectCategoryResource($action->handle($request->toData())->loadCount('projects')), 'Created successfully.', 201);
    }

    public function show(ProjectCategory $projectCategory): JsonResponse
    {
        $this->authorize('view', $projectCategory);

        return ApiResponse::success(new AdminProjectCategoryResource($projectCategory->loadCount('projects')), 'Record retrieved successfully.');
    }

    public function update(ProjectCategoryRequest $request, ProjectCategory $projectCategory, UpdateProjectCategory $action): JsonResponse
    {
        return ApiResponse::success(new AdminProjectCategoryResource($action->handle($projectCategory, $request->toData())->refresh()->loadCount('projects')), 'Updated successfully.');
    }

    public function destroy(ProjectCategory $projectCategory, DeleteProjectCategory $action): JsonResponse
    {
        $this->authorize('delete', $projectCategory);
        $action->handle($projectCategory);

        return ApiResponse::success(message: 'Deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, ProjectCategory::class);
    }
}

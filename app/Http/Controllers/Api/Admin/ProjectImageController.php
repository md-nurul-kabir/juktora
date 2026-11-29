<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Projects\AddProjectImage;
use App\Actions\Projects\DeleteProjectImage;
use App\Actions\Projects\SetProjectCover;
use App\Actions\Projects\UpdateProjectImage;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\ProjectImageUpdateRequest;
use App\Http\Requests\Admin\ProjectImageUploadRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Resources\Admin\AdminProjectImageResource;
use App\Http\Resources\Admin\AdminProjectResource;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Support\ApiResponse;
use App\Support\Localized;
use Illuminate\Http\JsonResponse;

class ProjectImageController extends AdminController
{
    public function store(ProjectImageUploadRequest $request, Project $project, AddProjectImage $action): JsonResponse
    {
        $image = $action->handle($project, $request->file('image'), Localized::clean($request->input('alt')), Localized::clean($request->input('caption')));

        return ApiResponse::success([
            'image' => (new AdminProjectImageResource($image))->resolve($request),
            'cover_image_id' => $project->refresh()->cover_image_id,
        ], 'Image uploaded successfully.', 201);
    }

    public function update(ProjectImageUpdateRequest $request, Project $project, ProjectImage $image, UpdateProjectImage $action): JsonResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        return ApiResponse::success(new AdminProjectImageResource($action->handle($image, $request->toData())), 'Image updated successfully.');
    }

    public function destroy(Project $project, ProjectImage $image, DeleteProjectImage $action): JsonResponse
    {
        $this->authorize('update', $project);
        abort_unless($image->project_id === $project->id, 404);
        $action->handle($image);

        return ApiResponse::success(new AdminProjectResource($project->refresh()->load(['category', 'images', 'services'])), 'Image deleted successfully.');
    }

    public function cover(Project $project, ProjectImage $image, SetProjectCover $action): JsonResponse
    {
        $this->authorize('update', $project);
        $action->handle($project, $image);

        return ApiResponse::success(new AdminProjectResource($project->refresh()->load(['category', 'images', 'services'])), 'Cover image updated.');
    }

    public function reorder(ReorderRequest $request, Project $project, ReorderRecords $action): JsonResponse
    {
        $this->authorize('update', $project);
        $action->handle(ProjectImage::class, $request->validated('ids'), fn ($q) => $q->where('project_id', $project->id));

        return ApiResponse::success(new AdminProjectResource($project->refresh()->load(['category', 'images', 'services'])), 'Image order saved.');
    }
}

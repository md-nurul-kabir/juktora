<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Shared\ReorderRecords;
use App\Actions\Team\CreateTeamMember;
use App\Actions\Team\DeleteTeamMember;
use App\Actions\Team\UpdateTeamMember;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Requests\Admin\TeamMemberRequest;
use App\Http\Resources\Admin\AdminTeamMemberResource;
use App\Models\TeamMember;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TeamMemberController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', TeamMember::class);
        $query = $this->filtered(TeamMember::query(), $request, ['name', 'position'])->ordered();

        return ApiResponse::paginated(AdminTeamMemberResource::collection($query->paginate($this->perPage($request))), 'Team retrieved successfully.');
    }

    public function store(TeamMemberRequest $request, CreateTeamMember $action): JsonResponse
    {
        return ApiResponse::success(new AdminTeamMemberResource($action->handle($request->toData(), $request->file('photo'))), 'Team member created successfully.', 201);
    }

    public function show(TeamMember $team): JsonResponse
    {
        $this->authorize('view', $team);

        return ApiResponse::success(new AdminTeamMemberResource($team), 'Team member retrieved successfully.');
    }

    public function update(TeamMemberRequest $request, TeamMember $team, UpdateTeamMember $action): JsonResponse
    {
        $member = $action->handle($team, $request->toData(), $request->file('photo'), $request->boolean('remove_photo'));

        return ApiResponse::success(new AdminTeamMemberResource($member->refresh()), 'Team member updated successfully.');
    }

    public function destroy(TeamMember $team, DeleteTeamMember $action): JsonResponse
    {
        $this->authorize('delete', $team);
        $action->handle($team);

        return ApiResponse::success(message: 'Team member deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, TeamMember::class);
    }
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Shared\ReorderRecords;
use App\Actions\Stats\CreateStat;
use App\Actions\Stats\DeleteStat;
use App\Actions\Stats\UpdateStat;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Requests\Admin\StatRequest;
use App\Http\Resources\Admin\AdminStatResource;
use App\Models\Stat;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class StatController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Stat::class);
        $query = $this->filtered(Stat::query(), $request, ['label'])->ordered();

        return ApiResponse::paginated(AdminStatResource::collection($query->paginate($this->perPage($request))), 'Records retrieved successfully.');
    }

    public function store(StatRequest $request, CreateStat $action): JsonResponse
    {
        return ApiResponse::success(new AdminStatResource($action->handle($request->toData())), 'Created successfully.', 201);
    }

    public function show(Stat $stat): JsonResponse
    {
        $this->authorize('view', $stat);

        return ApiResponse::success(new AdminStatResource($stat), 'Record retrieved successfully.');
    }

    public function update(StatRequest $request, Stat $stat, UpdateStat $action): JsonResponse
    {
        return ApiResponse::success(new AdminStatResource($action->handle($stat, $request->toData())->refresh()), 'Updated successfully.');
    }

    public function destroy(Stat $stat, DeleteStat $action): JsonResponse
    {
        $this->authorize('delete', $stat);
        $action->handle($stat);

        return ApiResponse::success(message: 'Deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, Stat::class);
    }
}

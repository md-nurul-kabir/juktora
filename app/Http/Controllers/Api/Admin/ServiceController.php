<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Services\CreateService;
use App\Actions\Services\DeleteService;
use App\Actions\Services\UpdateService;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Requests\Admin\ServiceRequest;
use App\Http\Resources\Admin\AdminServiceResource;
use App\Models\Service;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ServiceController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Service::class);
        $query = $this->filtered(Service::query(), $request, ['title', 'short_description'])->ordered();

        return ApiResponse::paginated(AdminServiceResource::collection($query->paginate($this->perPage($request))), 'Records retrieved successfully.');
    }

    public function store(ServiceRequest $request, CreateService $action): JsonResponse
    {
        return ApiResponse::success(new AdminServiceResource($action->handle($request->toData())), 'Created successfully.', 201);
    }

    public function show(Service $service): JsonResponse
    {
        $this->authorize('view', $service);

        return ApiResponse::success(new AdminServiceResource($service), 'Record retrieved successfully.');
    }

    public function update(ServiceRequest $request, Service $service, UpdateService $action): JsonResponse
    {
        return ApiResponse::success(new AdminServiceResource($action->handle($service, $request->toData())->refresh()), 'Updated successfully.');
    }

    public function destroy(Service $service, DeleteService $action): JsonResponse
    {
        $this->authorize('delete', $service);
        $action->handle($service);

        return ApiResponse::success(message: 'Deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, Service::class);
    }
}

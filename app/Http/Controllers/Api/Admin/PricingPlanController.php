<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Pricing\CreatePricingPlan;
use App\Actions\Pricing\DeletePricingPlan;
use App\Actions\Pricing\UpdatePricingPlan;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\PricingPlanRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Resources\Admin\AdminPricingPlanResource;
use App\Models\PricingPlan;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PricingPlanController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', PricingPlan::class);
        $query = $this->filtered(PricingPlan::query(), $request, ['name', 'audience'])->ordered();

        return ApiResponse::paginated(AdminPricingPlanResource::collection($query->paginate($this->perPage($request))), 'Records retrieved successfully.');
    }

    public function store(PricingPlanRequest $request, CreatePricingPlan $action): JsonResponse
    {
        return ApiResponse::success(new AdminPricingPlanResource($action->handle($request->toData())), 'Created successfully.', 201);
    }

    public function show(PricingPlan $pricingPlan): JsonResponse
    {
        $this->authorize('view', $pricingPlan);

        return ApiResponse::success(new AdminPricingPlanResource($pricingPlan), 'Record retrieved successfully.');
    }

    public function update(PricingPlanRequest $request, PricingPlan $pricingPlan, UpdatePricingPlan $action): JsonResponse
    {
        return ApiResponse::success(new AdminPricingPlanResource($action->handle($pricingPlan, $request->toData())->refresh()), 'Updated successfully.');
    }

    public function destroy(PricingPlan $pricingPlan, DeletePricingPlan $action): JsonResponse
    {
        $this->authorize('delete', $pricingPlan);
        $action->handle($pricingPlan);

        return ApiResponse::success(message: 'Deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, PricingPlan::class);
    }
}

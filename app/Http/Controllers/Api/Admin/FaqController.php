<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Faqs\CreateFaq;
use App\Actions\Faqs\DeleteFaq;
use App\Actions\Faqs\UpdateFaq;
use App\Actions\Shared\ReorderRecords;
use App\Http\Requests\Admin\FaqRequest;
use App\Http\Requests\Admin\ReorderRequest;
use App\Http\Resources\Admin\AdminFaqResource;
use App\Models\Faq;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FaqController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Faq::class);
        $query = $this->filtered(Faq::query(), $request, ['question', 'answer'])->ordered();

        return ApiResponse::paginated(AdminFaqResource::collection($query->paginate($this->perPage($request))), 'Records retrieved successfully.');
    }

    public function store(FaqRequest $request, CreateFaq $action): JsonResponse
    {
        return ApiResponse::success(new AdminFaqResource($action->handle($request->toData())), 'Created successfully.', 201);
    }

    public function show(Faq $faq): JsonResponse
    {
        $this->authorize('view', $faq);

        return ApiResponse::success(new AdminFaqResource($faq), 'Record retrieved successfully.');
    }

    public function update(FaqRequest $request, Faq $faq, UpdateFaq $action): JsonResponse
    {
        return ApiResponse::success(new AdminFaqResource($action->handle($faq, $request->toData())->refresh()), 'Updated successfully.');
    }

    public function destroy(Faq $faq, DeleteFaq $action): JsonResponse
    {
        $this->authorize('delete', $faq);
        $action->handle($faq);

        return ApiResponse::success(message: 'Deleted successfully.');
    }

    public function reorder(ReorderRequest $request, ReorderRecords $action): JsonResponse
    {
        return $this->reorderModel($request, $action, Faq::class);
    }
}

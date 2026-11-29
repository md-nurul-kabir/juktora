<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Inquiries\ExportInquiries;
use App\Http\Requests\Admin\InquiryUpdateRequest;
use App\Http\Resources\InquiryResource;
use App\Models\Inquiry;
use App\Support\ApiResponse;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Inquiry::class);

        return ApiResponse::paginated(InquiryResource::collection($this->query($request)->latest('id')->paginate($this->perPage($request))), 'Inquiries retrieved successfully.');
    }

    public function show(Inquiry $inquiry): JsonResponse
    {
        $this->authorize('view', $inquiry);

        return ApiResponse::success(new InquiryResource($inquiry), 'Inquiry retrieved successfully.');
    }

    public function update(InquiryUpdateRequest $request, Inquiry $inquiry): JsonResponse
    {
        $inquiry->update($request->validated());

        return ApiResponse::success(new InquiryResource($inquiry->refresh()), 'Inquiry updated successfully.');
    }

    public function destroy(Inquiry $inquiry): JsonResponse
    {
        $this->authorize('delete', $inquiry);
        $inquiry->delete();

        return ApiResponse::success(message: 'Inquiry deleted successfully.');
    }

    public function export(Request $request, ExportInquiries $action): StreamedResponse
    {
        $this->authorize('viewAny', Inquiry::class);

        return $action->handle($this->query($request));
    }

    private function query(Request $request): Builder
    {
        $request->validate([
            'status' => ['nullable', 'in:'.implode(',', config('site.inquiry.statuses'))],
            'type' => ['nullable', 'in:contact,project_brief'],
            'locale' => ['nullable', 'in:en,bn'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date'],
        ]);

        return Inquiry::query()
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->input('status')))
            ->when($request->filled('type'), fn ($q) => $q->where('type', $request->input('type')))
            ->when($request->filled('locale'), fn ($q) => $q->where('locale', $request->input('locale')))
            ->when($request->filled('from'), fn ($q) => $q->whereDate('created_at', '>=', $request->date('from')))
            ->when($request->filled('to'), fn ($q) => $q->whereDate('created_at', '<=', $request->date('to')))
            ->when($request->filled('search'), function ($q) use ($request) {
                $term = '%'.$request->string('search')->limit(100).'%';
                $q->where(fn ($inner) => $inner->where('name', 'like', $term)->orWhere('email', 'like', $term)
                    ->orWhere('reference', 'like', $term)->orWhere('company', 'like', $term)->orWhere('message', 'like', $term));
            });
    }
}

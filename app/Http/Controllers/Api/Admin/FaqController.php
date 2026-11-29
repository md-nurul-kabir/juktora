<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Faqs\CreateFaq;
use App\Actions\Faqs\DeleteFaq;
use App\Actions\Faqs\UpdateFaq;
use App\Data\FaqData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Faq\StoreFaqRequest;
use App\Http\Requests\Faq\UpdateFaqRequest;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize("manage", Faq::class);

        return ApiResponse::success(
            FaqResource::collection(Faq::orderBy("sort_order")->get()),
            "FAQs retrieved successfully."
        );
    }

    public function store(StoreFaqRequest $request): JsonResponse
    {
        $faq = (new CreateFaq())->handle(FaqData::from($request->validated()));

        return ApiResponse::success(new FaqResource($faq), "FAQ created successfully.", 201);
    }

    public function update(UpdateFaqRequest $request, Faq $faq): JsonResponse
    {
        $faq = (new UpdateFaq())->handle($faq, FaqData::from($request->validated()));

        return ApiResponse::success(new FaqResource($faq), "FAQ updated successfully.");
    }

    public function destroy(Faq $faq): JsonResponse
    {
        $this->authorize("manage", Faq::class);

        (new DeleteFaq())->handle($faq);

        return ApiResponse::success(message: "FAQ deleted successfully.");
    }
}

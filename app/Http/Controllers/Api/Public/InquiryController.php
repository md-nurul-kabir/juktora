<?php

namespace App\Http\Controllers\Api\Public;

use App\Actions\Inquiries\SubmitInquiry;
use App\Http\Controllers\Controller;
use App\Http\Requests\Public\StoreInquiryRequest;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class InquiryController extends Controller
{
    public function store(StoreInquiryRequest $request, SubmitInquiry $action): JsonResponse
    {
        if ($request->isSpam()) {
            // Honeypot: pretend success, store and send nothing.
            return ApiResponse::success(['reference' => null], __('inquiry.success'), 201);
        }

        $inquiry = $action->handle($request->toData());

        return ApiResponse::success(['reference' => $inquiry->reference], __('inquiry.success'), 201);
    }
}

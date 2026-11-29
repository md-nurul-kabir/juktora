<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\FaqResource;
use App\Models\Faq;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        return ApiResponse::success(
            FaqResource::collection(Faq::published()->orderBy("sort_order")->get()),
            "FAQs retrieved successfully."
        );
    }
}

<?php

namespace App\Http\Controllers\Api\Public;

use App\Actions\Site\BuildLayoutPayload;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class LayoutController extends Controller
{
    public function __invoke(BuildLayoutPayload $payload): JsonResponse
    {
        return ApiResponse::success($payload->handle(), 'Site layout retrieved successfully.');
    }
}

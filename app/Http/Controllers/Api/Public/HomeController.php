<?php

namespace App\Http\Controllers\Api\Public;

use App\Actions\Site\BuildHomePayload;
use App\Http\Controllers\Controller;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function __invoke(BuildHomePayload $payload): JsonResponse
    {
        return ApiResponse::success($payload->handle(), 'Home content retrieved successfully.');
    }
}

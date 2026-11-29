<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\BannerResource;
use App\Models\Banner;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BannerController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $placement = $request->validate(['placement' => ['required', 'in:home_sidebar,posts_sidebar']])['placement'];
        return ApiResponse::success(BannerResource::collection(Banner::where('placement', $placement)->where('is_active', true)->orderBy('sort_order')->get()), 'Banners retrieved successfully.');
    }
}

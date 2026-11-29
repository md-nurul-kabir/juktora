<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostCategoryResource;
use App\Models\PostCategory;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class PostCategoryController extends Controller
{
    public function index(): JsonResponse
    {
        $categories = PostCategory::where('is_active', true)->withCount(['posts' => fn ($q) => $q->where('status', 'published')->whereNotNull('published_at')->where('published_at', '<=', now())])->orderBy('sort_order')->get();
        return ApiResponse::success(PostCategoryResource::collection($categories), 'Post categories retrieved successfully.');
    }
}

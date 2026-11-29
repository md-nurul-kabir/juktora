<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PopularPostController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $limit = min(10, max(1, $request->integer('limit', 5)));
        $posts = Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])->orderByDesc('view_count')->limit($limit)->get();
        return ApiResponse::success(PostResource::collection($posts), 'Popular posts retrieved successfully.');
    }
}

<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\IncrementViewCount;
use App\Support\ApiResponse;
use App\Support\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Insights — only available when the show_insights feature is on. */
class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        abort_unless(SiteSettings::get('show_insights'), 404);
        $query = Post::published()->with('author')
            ->when($request->filled('search'), fn ($q) => $q->searchTranslated($request->string('search')->limit(100)->toString(), ['title', 'excerpt']))
            ->latest('published_at');

        return ApiResponse::paginated(PostResource::collection($query->paginate(9)), 'Posts retrieved successfully.');
    }

    public function show(Request $request, string $slug, IncrementViewCount $views): JsonResponse
    {
        abort_unless(SiteSettings::get('show_insights'), 404);
        $post = Post::published()->with('author')->where('slug', $slug)->firstOrFail();
        $views->handle($post, $request->ip());

        return ApiResponse::success(new PostResource($post), 'Post retrieved successfully.');
    }
}

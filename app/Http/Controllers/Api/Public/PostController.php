<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\IncrementViewCount;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)]);
        if ($request->filled('category')) $query->whereHas('categories', fn ($q) => $q->where('slug', $request->query('category'))->where('is_active', true));
        if ($request->filled('search')) {
            $term = addcslashes($request->string('search')->toString(), '%_\\');
            $query->where('title', 'like', "%{$term}%");
        }
        $posts = $query->latest('published_at')->paginate(min(48, max(1, $request->integer('per_page', 12))));

        return ApiResponse::paginated(PostResource::collection($posts), "Posts retrieved successfully.");
    }

    public function show(string $slug, Request $request, IncrementViewCount $views): JsonResponse
    {
        $post = Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])->where("slug", $slug)->firstOrFail();
        $views->handle($post, $request->ip());
        $post->setRelation('related', Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])->whereKeyNot($post->id)->whereHas('categories', fn ($q) => $q->whereIn('post_categories.id', $post->categories->pluck('id')))->latest('published_at')->limit(3)->get());

        return ApiResponse::success(array_merge((new PostResource($post))->resolve(), ['related' => PostResource::collection($post->related)->resolve()]), "Post retrieved successfully.");
    }
}

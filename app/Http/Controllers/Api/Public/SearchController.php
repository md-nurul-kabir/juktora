<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\PostResource;
use App\Http\Resources\ProductResource;
use App\Models\Post;
use App\Models\Product;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $query = $request->validate(['q' => ['required', 'string', 'min:2', 'max:100']])['q'];
        $escaped = addcslashes($query, '%_\\');
        $products = Product::with('category')->where('is_active', true)->whereHas('category', fn ($q) => $q->where('is_active', true))->where('name', 'like', "%{$escaped}%")->limit(5)->get();
        $posts = Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])->where('title', 'like', "%{$escaped}%")->limit(5)->get();
        return ApiResponse::success(['products' => ProductResource::collection($products)->resolve(), 'posts' => PostResource::collection($posts)->resolve()], 'Search results retrieved successfully.');
    }
}

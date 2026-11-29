<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Services\IncrementViewCount;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Product::with('category')->where('is_active', true)->whereHas('category', fn ($category) => $category->where('is_active', true));
        if ($request->filled('category')) {
            $query->whereHas('category', fn ($category) => $category->where('slug', $request->string('category')));
        }
        if ($request->filled('search')) {
            $term = addcslashes($request->string('search')->toString(), '%_\\');
            $query->where('name', 'like', "%{$term}%");
        }
        match ($request->query('sort')) {
            'popular' => $query->orderByDesc('view_count'),
            'name' => $query->orderBy('name'),
            default => $query->latest(),
        };
        $products = $query->paginate(min(48, max(1, $request->integer('per_page', 12))));

        return ApiResponse::paginated(ProductResource::collection($products), "Products retrieved successfully.");
    }

    public function show(string $slug, Request $request, IncrementViewCount $views): JsonResponse
    {
        $product = Product::with('category')->where('is_active', true)->whereHas('category', fn ($q) => $q->where('is_active', true))->where('slug', $slug)->firstOrFail();
        $views->handle($product, $request->ip());
        $product->load('category');
        $product->setRelation('related', Product::with('category')->where('is_active', true)->where('product_category_id', $product->product_category_id)->whereKeyNot($product->id)->limit(4)->get());

        return ApiResponse::success(array_merge((new ProductResource($product))->resolve(), ['related' => ProductResource::collection($product->related)->resolve()]), "Product retrieved successfully.");
    }
}

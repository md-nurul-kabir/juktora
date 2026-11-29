<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\ProductCategories\CreateProductCategory;
use App\Actions\ProductCategories\DeleteProductCategory;
use App\Actions\ProductCategories\ReorderProductCategories;
use App\Actions\ProductCategories\UpdateProductCategory;
use App\Http\Controllers\Controller;
use App\Http\Requests\ProductCategory\StoreProductCategoryRequest;
use App\Http\Requests\ProductCategory\UpdateProductCategoryRequest;
use App\Http\Resources\ProductCategoryResource;
use App\Models\ProductCategory;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('manage', ProductCategory::class);
        $rows = ProductCategory::withCount('products')->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.addcslashes($request->string('search')->toString(), '%_\\').'%'))->orderBy('sort_order')->paginate(min(48, max(1, $request->integer('per_page', 15))));
        return ApiResponse::paginated(ProductCategoryResource::collection($rows), 'Product categories retrieved successfully.');
    }

    public function store(StoreProductCategoryRequest $request, CreateProductCategory $action): JsonResponse
    {
        return ApiResponse::success(new ProductCategoryResource($action->handle($request->validated())), 'Product category created successfully.', 201);
    }

    public function show(ProductCategory $productCategory): JsonResponse
    {
        $this->authorize('manage', ProductCategory::class);
        return ApiResponse::success(new ProductCategoryResource($productCategory->loadCount('products')), 'Product category retrieved successfully.');
    }

    public function update(UpdateProductCategoryRequest $request, ProductCategory $productCategory, UpdateProductCategory $action): JsonResponse
    {
        return ApiResponse::success(new ProductCategoryResource($action->handle($productCategory, $request->validated())), 'Product category updated successfully.');
    }

    public function destroy(ProductCategory $productCategory, DeleteProductCategory $action): JsonResponse
    {
        $this->authorize('manage', ProductCategory::class);
        $action->handle($productCategory);
        return ApiResponse::success(message: 'Product category deleted successfully.');
    }

    public function reorder(Request $request, ReorderProductCategories $action): JsonResponse
    {
        $this->authorize('manage', ProductCategory::class);
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer', 'distinct', 'exists:product_categories,id']])['ids'];
        $action->handle($ids);
        return ApiResponse::success(message: 'Product categories reordered successfully.');
    }
}

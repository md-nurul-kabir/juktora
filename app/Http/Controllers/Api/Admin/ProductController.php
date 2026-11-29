<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Products\CreateProduct;
use App\Actions\Products\DeleteProduct;
use App\Actions\Products\UpdateProduct;
use App\Data\ProductData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Product\StoreProductRequest;
use App\Http\Requests\Product\UpdateProductRequest;
use App\Http\Resources\ProductResource;
use App\Models\Product;
use App\Support\ApiResponse;
use App\Services\MediaService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize("manage", Product::class);

        $products = Product::with('category')->when($request->filled("category"), fn ($q) => $q->whereHas('category', fn ($category) => $category->where('slug', $request->string('category'))))
            ->when($request->filled("search"), fn ($q) => $q->where("name", "like", "%{$request->string('search')}%"))
            ->latest()
            ->paginate($request->integer("per_page", 15));

        return ApiResponse::paginated(ProductResource::collection($products), "Products retrieved successfully.");
    }

    public function store(StoreProductRequest $request): JsonResponse
    {
        $imagePath = $request->file("image") ? app(MediaService::class)->store($request->file('image'), 'products') : null;

        $validated = $request->validated();
        $product = (new CreateProduct())->handle(ProductData::from(collect($validated)->except(['image', 'slug'])->all()), $imagePath, $validated['slug'] ?? null);

        return ApiResponse::success(new ProductResource($product), "Product created successfully.", 201);
    }

    public function show(Product $product): JsonResponse
    {
        $this->authorize("manage", Product::class);

        return ApiResponse::success(new ProductResource($product->load('category')), "Product retrieved successfully.");
    }

    public function update(UpdateProductRequest $request, Product $product): JsonResponse
    {
        // Delete old image if it exists
        $validated = $request->validated();
        $imagePath = $request->file('image') ? app(MediaService::class)->replace($product->image, $request->file('image'), 'products') : null;
        $product = (new UpdateProduct())->handle($product, ProductData::from(collect($validated)->except(['image', 'slug'])->all()), $imagePath);
        if (isset($validated['slug'])) {
            $product->update(['slug' => $validated['slug']]);
        }
        return ApiResponse::success(new ProductResource($product->load('category')), "Product updated successfully.");
    }

    public function destroy(Product $product): JsonResponse
    {
        $this->authorize("manage", Product::class);

        (new DeleteProduct())->handle($product);

        return ApiResponse::success(message: "Product deleted successfully.");
    }
}

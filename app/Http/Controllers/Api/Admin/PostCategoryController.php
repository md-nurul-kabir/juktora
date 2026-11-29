<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\PostCategories\SavePostCategory;
use App\Actions\PostCategories\ReorderPostCategories;
use App\Http\Controllers\Controller;
use App\Http\Requests\PostCategory\StorePostCategoryRequest;
use App\Http\Requests\PostCategory\UpdatePostCategoryRequest;
use App\Http\Resources\PostCategoryResource;
use App\Models\PostCategory;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostCategoryController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('manage', PostCategory::class);
        $rows = PostCategory::withCount('posts')->when($request->filled('search'), fn ($q) => $q->where('name', 'like', '%'.addcslashes($request->string('search')->toString(), '%_\\').'%'))->orderBy('sort_order')->paginate(min(48, max(1, $request->integer('per_page', 15))));
        return ApiResponse::paginated(PostCategoryResource::collection($rows), 'Post categories retrieved successfully.');
    }
    public function store(StorePostCategoryRequest $request, SavePostCategory $action): JsonResponse { return ApiResponse::success(new PostCategoryResource($action->create($request->validated())), 'Post category created successfully.', 201); }
    public function show(PostCategory $postCategory): JsonResponse { $this->authorize('manage', PostCategory::class); return ApiResponse::success(new PostCategoryResource($postCategory->loadCount('posts')), 'Post category retrieved successfully.'); }
    public function update(UpdatePostCategoryRequest $request, PostCategory $postCategory, SavePostCategory $action): JsonResponse { return ApiResponse::success(new PostCategoryResource($action->update($postCategory, $request->validated())), 'Post category updated successfully.'); }
    public function destroy(PostCategory $postCategory): JsonResponse { $this->authorize('manage', PostCategory::class); $postCategory->posts()->detach(); $postCategory->delete(); return ApiResponse::success(message: 'Post category deleted successfully.'); }
    public function reorder(Request $request, ReorderPostCategories $action): JsonResponse
    {
        $this->authorize('manage', PostCategory::class);
        $ids = $request->validate(['ids' => ['required', 'array'], 'ids.*' => ['integer', 'distinct', 'exists:post_categories,id']])['ids'];
        $action->handle($ids);
        return ApiResponse::success(message: 'Post categories reordered successfully.');
    }
}

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Posts\DeletePost;
use App\Actions\Posts\PublishPost;
use App\Actions\Posts\SavePost;
use App\Http\Requests\Admin\PostRequest;
use App\Http\Resources\Admin\AdminPostResource;
use App\Models\Post;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PostController extends AdminController
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize('viewAny', Post::class);
        $query = $this->filtered(Post::query()->with('author'), $request, ['title', 'excerpt'])
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->string('status')))
            ->latest('id');

        return ApiResponse::paginated(AdminPostResource::collection($query->paginate($this->perPage($request))), 'Posts retrieved successfully.');
    }

    public function store(PostRequest $request, SavePost $action): JsonResponse
    {
        $post = $action->handle(new Post, $request->toData(), $request->file('cover_image'), false, $request->user()->id);

        return ApiResponse::success(new AdminPostResource($post->load('author')), 'Post created successfully.', 201);
    }

    public function show(Post $post): JsonResponse
    {
        $this->authorize('update', $post);

        return ApiResponse::success(new AdminPostResource($post->load('author')), 'Post retrieved successfully.');
    }

    public function update(PostRequest $request, Post $post, SavePost $action): JsonResponse
    {
        $post = $action->handle($post, $request->toData(), $request->file('cover_image'), $request->boolean('remove_cover_image'));

        return ApiResponse::success(new AdminPostResource($post->refresh()->load('author')), 'Post updated successfully.');
    }

    public function destroy(Post $post, DeletePost $action): JsonResponse
    {
        $this->authorize('delete', $post);
        $action->handle($post);

        return ApiResponse::success(message: 'Post deleted successfully.');
    }

    public function publish(Post $post, PublishPost $action): JsonResponse
    {
        $this->authorize('publish', $post);

        return ApiResponse::success(new AdminPostResource($action->handle($post)->load('author')), 'Post published.');
    }

    public function unpublish(Post $post, PublishPost $action): JsonResponse
    {
        $this->authorize('publish', $post);

        return ApiResponse::success(new AdminPostResource($action->handle($post, false)->load('author')), 'Post moved to drafts.');
    }
}

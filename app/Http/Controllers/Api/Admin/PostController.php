<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Posts\CreatePost;
use App\Actions\Posts\DeletePost;
use App\Actions\Posts\PublishPost;
use App\Actions\Posts\UnpublishPost;
use App\Actions\Posts\UpdatePost;
use App\Data\PostData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StorePostRequest;
use App\Http\Requests\Post\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\MediaService;

class PostController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $this->authorize("viewAny", Post::class);

        $posts = Post::with(["author", "clients", "categories"])
            ->when($request->filled("status"), fn ($q) => $q->where("status", $request->string("status")))
            ->when($request->filled("search"), fn ($q) => $q->where("title", "like", "%{$request->string("search")}%"))
            ->latest()
            ->paginate($request->integer("per_page", 15));

        return ApiResponse::paginated(PostResource::collection($posts), "Posts retrieved successfully.");
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $coverImagePath = $request->file("cover_image") ? app(MediaService::class)->store($request->file('cover_image'), 'posts') : null;

        $post = (new CreatePost())->handle(
            PostData::from(collect($request->validated())->except('cover_image')->all()),
            $request->user(),
            $coverImagePath
        );

        return ApiResponse::success(new PostResource($post), "Post created successfully.", 201);
    }

    public function show(Post $post): JsonResponse
    {
        $this->authorize("update", $post);

        return ApiResponse::success(
            new PostResource($post->load(["author", "clients", "categories"])),
            "Post retrieved successfully."
        );
    }

    public function update(UpdatePostRequest $request, Post $post): JsonResponse
    {
        $coverImagePath = $request->file('cover_image') ? app(MediaService::class)->replace($post->cover_image, $request->file('cover_image'), 'posts') : null;
        $post = (new UpdatePost())->handle($post, PostData::from(collect($request->validated())->except('cover_image')->all()), $coverImagePath);

        return ApiResponse::success(new PostResource($post->load(['author', 'clients', 'categories'])), "Post updated successfully.");
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->authorize("delete", $post);

        (new DeletePost())->handle($post);

        return ApiResponse::success(message: "Post deleted successfully.");
    }

    public function publish(Post $post): JsonResponse
    {
        $this->authorize("publish", $post);

        $post = (new PublishPost())->handle($post);

        return ApiResponse::success(new PostResource($post), "Post published successfully.");
    }

    public function unpublish(Post $post): JsonResponse
    {
        $this->authorize("publish", $post);

        $post = (new UnpublishPost())->handle($post);

        return ApiResponse::success(new PostResource($post), "Post moved back to draft.");
    }
}

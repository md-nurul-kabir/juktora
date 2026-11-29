<?php

namespace App\Actions\Posts;

use App\Data\PostData;
use App\Models\Post;
use App\Models\User;
use App\Services\HtmlSanitizer;
use App\Services\UniqueSlug;
use Spatie\LaravelData\Optional;

class CreatePost
{
    public function handle(PostData $data, User $author, ?string $coverImagePath = null): Post
    {
        $post = Post::create([
            "user_id" => $author->id,
            "title" => $data->title,
            "slug" => $data->slug ?: app(UniqueSlug::class)->make($data->title, Post::class),
            "excerpt" => $data->excerpt,
            "body" => app(HtmlSanitizer::class)->clean($data->body),
            "status" => $data->status,
            "cover_image" => $coverImagePath,
            "published_at" => $data->status === "published" ? now() : null,
            "is_featured" => $data->is_featured,
            "meta_title" => $data->meta_title,
            "meta_description" => $data->meta_description,
        ]);

        if (! $data->client_ids instanceof Optional) {
            $post->clients()->sync($data->client_ids);
        }
        if (! $data->category_ids instanceof Optional) $post->categories()->sync($data->category_ids);

        return $post->load(["author", "clients"]);
    }

}

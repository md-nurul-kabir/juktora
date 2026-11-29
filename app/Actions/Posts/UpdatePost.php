<?php

namespace App\Actions\Posts;

use App\Data\PostData;
use App\Models\Post;
use App\Services\HtmlSanitizer;
use Spatie\LaravelData\Optional;

class UpdatePost
{
    public function handle(Post $post, PostData $data, ?string $coverImagePath = null): Post
    {
        $wasPublished = $post->status === "published";

        $post->update([
            "title" => $data->title,
            "excerpt" => $data->excerpt,
            "body" => app(HtmlSanitizer::class)->clean($data->body),
            "status" => $data->status,
            "cover_image" => $coverImagePath ?? $post->cover_image,
            "published_at" => ! $wasPublished && $data->status === "published"
                ? now()
                : $post->published_at,
            "is_featured" => $data->is_featured,
            "meta_title" => $data->meta_title,
            "meta_description" => $data->meta_description,
            "slug" => $data->slug ?: $post->slug,
        ]);

        if (! $data->client_ids instanceof Optional) {
            $post->clients()->sync($data->client_ids);
        }
        if (! $data->category_ids instanceof Optional) $post->categories()->sync($data->category_ids);

        return $post->fresh(["author", "clients"]);
    }
}

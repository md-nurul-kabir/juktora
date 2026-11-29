<?php

namespace App\Actions\Posts;

use App\Data\PostData;
use App\Models\Post;
use App\Services\MediaService;
use App\Services\UniqueSlug;
use Illuminate\Http\UploadedFile;
use Throwable;

class SavePost
{
    public function __construct(private readonly MediaService $media, private readonly UniqueSlug $slugs) {}

    public function handle(Post $post, PostData $data, ?UploadedFile $cover = null, bool $removeCover = false, ?int $userId = null): Post
    {
        $values = $data->toArray();
        $old = $post->cover_image;
        $new = $cover ? $this->media->store($cover, 'posts') : null;

        try {
            $explicit = $values['slug'] ?? null;
            unset($values['slug']);
            $post->fill($values);
            if ($userId && ! $post->exists) {
                $post->user_id = $userId;
            }
            if ($explicit) {
                $post->slug = $this->slugs->make($explicit, Post::class, $post->getKey());
            } elseif (! $post->slug) {
                $post->slug = $this->slugs->make((string) $post->getTranslation('title', 'en', false), Post::class, $post->getKey());
            }
            if (($values['status'] ?? $post->status) === 'published' && ! $post->published_at) {
                $post->published_at = now();
            }
            if ($new) {
                $post->cover_image = $new;
            } elseif ($removeCover) {
                $post->cover_image = null;
            }
            $post->save();
        } catch (Throwable $e) {
            $this->media->delete($new);

            throw $e;
        }

        if ($old && ($new || $removeCover)) {
            $this->media->delete($old);
        }

        return $post;
    }
}

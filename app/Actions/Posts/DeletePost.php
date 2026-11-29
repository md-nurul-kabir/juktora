<?php

namespace App\Actions\Posts;

use App\Models\Post;
use App\Services\MediaService;

class DeletePost
{
    public function __construct(private readonly MediaService $media) {}

    public function handle(Post $post): void
    {
        $cover = $post->cover_image;
        $post->delete();
        $this->media->delete($cover);
    }
}

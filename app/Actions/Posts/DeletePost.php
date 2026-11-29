<?php

namespace App\Actions\Posts;

use App\Models\Post;
use App\Services\MediaService;

class DeletePost
{
    public function handle(Post $post): void
    {
        $post->clients()->detach();
        $post->categories()->detach();
        app(MediaService::class)->delete($post->cover_image);
        $post->delete();
    }
}

<?php

namespace App\Actions\Posts;

use App\Models\Post;

class PublishPost
{
    public function handle(Post $post): Post
    {
        $post->update([
            "status" => "published",
            "published_at" => $post->published_at ?? now(),
        ]);

        return $post->fresh();
    }
}

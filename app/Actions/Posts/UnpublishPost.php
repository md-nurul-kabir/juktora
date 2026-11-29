<?php

namespace App\Actions\Posts;

use App\Models\Post;

class UnpublishPost
{
    public function handle(Post $post): Post
    {
        $post->update(["status" => "draft"]);

        return $post->fresh();
    }
}

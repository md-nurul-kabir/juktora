<?php

namespace App\Actions\Posts;

use App\Models\Post;

class PublishPost
{
    public function handle(Post $post, bool $publish = true): Post
    {
        $post->status = $publish ? 'published' : 'draft';
        if ($publish && ! $post->published_at) {
            $post->published_at = now();
        }
        $post->save();

        return $post;
    }
}

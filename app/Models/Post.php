<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    use HasFactory;

    protected $fillable = [
        "user_id",
        "title",
        "slug",
        "excerpt",
        "body",
        "cover_image",
        "status",
        "published_at",
        "is_featured",
        "view_count",
        "meta_title",
        "meta_description",
    ];

    protected function casts(): array
    {
        return [
            "published_at" => "datetime",
            "is_featured" => "boolean",
        ];
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, "user_id");
    }

    /** Keep Eloquent's conventional belongs-to factory inference working. */
    public function user(): BelongsTo
    {
        return $this->author();
    }

    public function clients(): BelongsToMany
    {
        return $this->belongsToMany(Client::class, "post_client");
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(PostCategory::class, 'post_post_category');
    }

    public function scopePublished($query)
    {
        return $query->where("status", "published")
            ->whereNotNull("published_at")
            ->where("published_at", "<=", now());
    }
}

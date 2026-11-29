<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitePage extends Model
{
    use HasFactory;

    protected $fillable = ['slug', 'title', 'subtitle', 'hero_image', 'body', 'sections', 'meta_title', 'meta_description'];

    protected function casts(): array
    {
        return ['sections' => 'array'];
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HomeSection extends Model
{
    use HasFactory;

    protected $fillable = ['key', 'title', 'highlight', 'subtitle', 'item_limit', 'config', 'is_visible', 'sort_order'];

    protected function casts(): array
    {
        return ['config' => 'array', 'is_visible' => 'boolean'];
    }
}

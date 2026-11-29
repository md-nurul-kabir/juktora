<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    use HasFactory, Sortable, Translatable;

    protected $fillable = ['name', 'position', 'bio', 'photo', 'links', 'sort_order', 'is_active'];

    public array $translatable = ['name', 'position', 'bio'];

    protected function casts(): array
    {
        return ['links' => 'array', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }
}

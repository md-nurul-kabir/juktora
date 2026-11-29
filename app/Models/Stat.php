<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stat extends Model
{
    use HasFactory, Sortable, Translatable;

    protected $fillable = ['label', 'value', 'icon', 'sort_order', 'is_active'];

    public array $translatable = ['label'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean', 'sort_order' => 'integer'];
    }
}

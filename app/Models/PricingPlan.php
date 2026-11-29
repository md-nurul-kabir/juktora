<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PricingPlan extends Model
{
    use HasFactory, Sortable, Translatable;

    protected $fillable = ['name', 'slug', 'group_key', 'group', 'audience', 'price_label', 'price_note', 'duration_label', 'features', 'badge', 'is_highlighted', 'cta_label', 'sort_order', 'is_active'];

    public array $translatable = ['name', 'group', 'audience', 'price_label', 'price_note', 'duration_label', 'features', 'badge', 'cta_label'];

    protected function casts(): array
    {
        return ['is_highlighted' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }
}

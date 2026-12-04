<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory, Sortable, Translatable;

    protected $fillable = ['title', 'slug', 'short_description', 'description', 'icon', 'features', 'is_featured', 'is_active', 'sort_order', 'type', 'audience', 'own_offer', 'rent_offer', 'subdomain'];

    public array $translatable = ['title', 'short_description', 'description', 'features', 'audience', 'own_offer', 'rent_offer'];

    protected function casts(): array
    {
        return ['is_featured' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function projects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class);
    }
}

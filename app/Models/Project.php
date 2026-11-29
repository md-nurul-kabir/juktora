<?php

namespace App\Models;

use App\Models\Concerns\Sortable;
use App\Models\Concerns\Translatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory, Sortable, Translatable;

    protected $fillable = ['title', 'slug', 'project_category_id', 'client_name', 'summary', 'description', 'link_url', 'tech_stack', 'year', 'cover_image_id', 'is_featured', 'is_active', 'sort_order'];

    public array $translatable = ['title', 'summary', 'description'];

    protected function casts(): array
    {
        return ['tech_stack' => 'array', 'year' => 'integer', 'is_featured' => 'boolean', 'is_active' => 'boolean', 'sort_order' => 'integer'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(ProjectCategory::class, 'project_category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProjectImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public function cover(): BelongsTo
    {
        return $this->belongsTo(ProjectImage::class, 'cover_image_id');
    }

    public function services(): BelongsToMany
    {
        return $this->belongsToMany(Service::class)->orderBy('services.sort_order');
    }
}

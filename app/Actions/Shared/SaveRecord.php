<?php

namespace App\Actions\Shared;

use App\Services\UniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Spatie\LaravelData\Data;

/**
 * Shared create/update persistence for slugged, sortable, translatable records.
 * Slugs are generated once from the English text and stay stable on rename
 * unless an explicit slug is sent.
 */
class SaveRecord
{
    public function __construct(private readonly UniqueSlug $slugs) {}

    public function handle(Model $model, Data $data, ?string $slugSource = null, array $except = []): Model
    {
        $attributes = collect($data->toArray())->except($except)->all();
        $hasSlug = in_array('slug', $model->getFillable(), true);
        $explicitSlug = $attributes['slug'] ?? null;
        unset($attributes['slug']);

        $model->fill($attributes);

        if ($hasSlug) {
            if ($explicitSlug) {
                $model->slug = $this->slugs->make($explicitSlug, $model::class, $model->getKey());
            } elseif (! $model->exists || ! $model->slug) {
                $source = $slugSource
                    ? ($model->getTranslation($slugSource, 'en', false) ?: $model->getTranslation($slugSource, 'bn', false))
                    : '';
                $model->slug = $this->slugs->make((string) $source, $model::class, $model->getKey());
            }
        }

        if (! $model->exists && method_exists($model, 'nextSortOrder') && empty($attributes['sort_order'])) {
            $model->sort_order = $model::nextSortOrder();
        }

        $model->save();

        return $model;
    }
}

<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Spatie\Translatable\HasTranslations;

/**
 * Spatie translatable + project helpers: ordering, active scope,
 * the "missing Bengali" filter and the admin bn_missing list.
 */
trait Translatable
{
    use HasTranslations {
        setTranslation as protected spatieSetTranslation;
    }

    /**
     * Lists are trimmed and emptied of blanks; an empty list is stored as ''
     * so spatie treats it as missing and falls back to English.
     */
    public function setTranslation(string $key, string $locale, $value): self
    {
        if (is_array($value) && array_is_list($value)) {
            $value = array_values(array_filter(
                array_map(fn ($v) => is_string($v) ? trim($v) : $v, $value),
                fn ($v) => $v !== '' && $v !== null && $v !== [],
            ));
            if ($value === []) {
                $value = '';
            }
        }

        return $this->spatieSetTranslation($key, $locale, $value);
    }

    /** Fields whose Bengali value is reported by bn_missing / the missing_bn filter. */
    public function bnCheckedFields(): array
    {
        return property_exists($this, 'bnChecked') ? $this->bnChecked : $this->translatable;
    }

    /** @return array<string,mixed> {en, bn} for each translatable attribute */
    public function translationsFor(string $key): array
    {
        $values = $this->getTranslations($key);

        return ['en' => $values['en'] ?? null, 'bn' => $values['bn'] ?? null];
    }

    public function bnMissing(): array
    {
        $missing = [];
        foreach ($this->bnCheckedFields() as $field) {
            $values = $this->getTranslations($field);
            $en = $values['en'] ?? null;
            $bn = $values['bn'] ?? null;
            $hasEn = ! ($en === null || $en === '' || $en === []);
            $hasBn = ! ($bn === null || $bn === '' || $bn === []);
            if ($hasEn && ! $hasBn) {
                $missing[] = $field;
            }
        }

        return $missing;
    }

    public function scopeMissingBn(Builder $query): Builder
    {
        $fields = $this->bnCheckedFields();

        return $query->where(function (Builder $q) use ($fields) {
            foreach ($fields as $field) {
                $q->orWhere(fn (Builder $inner) => $inner->whereNotNull("{$field}->en")->where(
                    fn (Builder $bn) => $bn->whereNull("{$field}->bn")->orWhere("{$field}->bn", '')
                ));
            }
        });
    }

    /** Search the English and Bengali value of the given translatable columns. */
    public function scopeSearchTranslated(Builder $query, ?string $term, array $columns): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        return $query->where(function (Builder $q) use ($columns, $like) {
            foreach ($columns as $column) {
                $q->orWhere("{$column}->en", 'like', $like)->orWhere("{$column}->bn", 'like', $like);
            }
        });
    }
}

<?php

namespace App\Support;

use App\Services\HtmlSanitizer;

/**
 * Validation rules and normalisation for bilingual input: { en: ..., bn: ... }.
 * English is required for primary fields, Bengali is always optional.
 */
class Localized
{
    public static function locales(): array
    {
        return array_keys(config('site.locales', ['en' => 'English']));
    }

    public static function text(string $field, bool $required = false, int $max = 255): array
    {
        $rules = [$field => [$required ? 'required' : 'nullable', 'array:'.implode(',', self::locales())]];
        foreach (self::locales() as $locale) {
            $rules["$field.$locale"] = [$required && $locale === 'en' ? 'required' : 'nullable', 'string', "max:$max"];
        }

        return $rules;
    }

    public static function list(string $field, int $maxItems = 8, int $maxLength = 100): array
    {
        $rules = [$field => ['nullable', 'array:'.implode(',', self::locales())]];
        foreach (self::locales() as $locale) {
            $rules["$field.$locale"] = ['nullable', 'array', "max:$maxItems"];
            $rules["$field.$locale.*"] = ['nullable', 'string', "max:$maxLength"];
        }

        return $rules;
    }

    /** Trim, turn '' into null, optionally sanitise HTML. Returns {en, bn}. */
    public static function clean(mixed $value, bool $html = false): array
    {
        $value = is_array($value) ? $value : ['en' => $value];
        $out = [];
        foreach (self::locales() as $locale) {
            $v = $value[$locale] ?? null;
            if (is_string($v)) {
                $v = $html ? app(HtmlSanitizer::class)->clean($v) : trim($v);
                if ($html && trim(strip_tags($v, '<img>')) === '') {
                    $v = '';
                }
            }
            $out[$locale] = ($v === '' ? null : $v);
        }

        return $out;
    }

    /** Trim, drop blanks, de-duplicate (case-insensitive) and cap each locale's list. */
    public static function cleanList(mixed $value, int $maxItems = 8, int $maxLength = 100): array
    {
        $value = is_array($value) ? $value : [];
        $out = [];
        foreach (self::locales() as $locale) {
            $out[$locale] = self::uniqueList($value[$locale] ?? [], $maxItems, $maxLength);
        }

        return $out;
    }

    public static function uniqueList(mixed $items, int $maxItems, int $maxLength): array
    {
        $seen = [];
        $list = [];
        foreach ((array) $items as $item) {
            if (! is_string($item)) {
                continue;
            }
            $item = mb_substr(trim(preg_replace('/\s+/u', ' ', $item) ?? ''), 0, $maxLength);
            $key = mb_strtolower($item);
            if ($item === '' || isset($seen[$key])) {
                continue;
            }
            $seen[$key] = true;
            $list[] = $item;
        }

        return array_slice($list, 0, $maxItems);
    }

    /** Admin shape: {en, bn} for each field + bn_missing. */
    public static function admin($model, array $fields): array
    {
        $out = [];
        foreach ($fields as $field) {
            $out[$field] = $model->translationsFor($field);
        }

        return $out;
    }
}

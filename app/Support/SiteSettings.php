<?php

namespace App\Support;

use App\Models\Setting;
use App\Services\MediaService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/**
 * Reads/writes registry-backed settings (config/site.php).
 * Translatable values are stored as JSON {"en": "...", "bn": "..."} in settings.value.
 */
class SiteSettings
{
    public const CACHE_KEY = 'settings.public';

    /** @return Collection<string, array> keyed by setting key */
    public static function definitions(): Collection
    {
        return collect(config('site.settings', []))->keyBy('key');
    }

    public static function definition(string $key): ?array
    {
        return self::definitions()->get($key);
    }

    /** @return string[] */
    public static function imageKeys(): array
    {
        return self::definitions()->where('type', 'image')->keys()->values()->all();
    }

    /** @return string[] */
    public static function translatableKeys(): array
    {
        return self::definitions()->where('translatable', true)->keys()->values()->all();
    }

    public static function locales(): array
    {
        return array_keys(config('site.locales', ['en' => 'English']));
    }

    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** Raw stored strings keyed by setting key (cached). */
    public static function stored(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            return Setting::query()->pluck('value', 'key')->all();
        });
    }

    /** Decoded value of a translatable setting: ['en' => ..., 'bn' => ...]. */
    public static function translations(string $key): array
    {
        $definition = self::definition($key);
        $stored = self::stored();
        $default = is_array($definition['default'] ?? null) ? $definition['default'] : ['en' => $definition['default'] ?? null];
        $values = [];
        if (array_key_exists($key, $stored)) {
            $decoded = json_decode((string) $stored[$key], true);
            $values = is_array($decoded) ? $decoded : ['en' => $stored[$key]];
        } else {
            $values = $default;
        }

        $out = [];
        foreach (self::locales() as $locale) {
            $value = $values[$locale] ?? null;
            $out[$locale] = ($value === '' ? null : $value);
        }

        return $out;
    }

    /** Typed value for one key; translatable keys are localised with English fallback. */
    public static function get(string $key, ?string $locale = null): mixed
    {
        $definition = self::definition($key);
        if (! $definition) {
            return self::stored()[$key] ?? null;
        }

        if ($definition['translatable']) {
            $translations = self::translations($key);
            $locale ??= app()->getLocale();

            return $translations[$locale] ?? $translations[config('app.fallback_locale', 'en')] ?? null;
        }

        $stored = self::stored();
        $value = array_key_exists($key, $stored) ? $stored[$key] : $definition['default'];

        return self::cast($definition, $value);
    }

    public static function cast(array $definition, mixed $value): mixed
    {
        return match ($definition['type']) {
            'boolean' => $value === null ? false : filter_var($value, FILTER_VALIDATE_BOOLEAN),
            'number' => $value === null || $value === '' ? null : $value + 0,
            default => $value === '' ? null : $value,
        };
    }

    /** Public, localised settings with image URLs resolved. */
    public static function publicValues(?string $locale = null): array
    {
        $media = app(MediaService::class);
        $values = [];
        foreach (self::definitions()->where('public', true) as $key => $definition) {
            $value = self::get($key, $locale);
            $values[$key] = $definition['type'] === 'image' ? $media->url($value) : $value;
        }

        return $values;
    }

    /** Admin view: translatable keys as {en, bn}, images as URLs. */
    public static function adminValues(): array
    {
        $media = app(MediaService::class);
        $values = [];
        foreach (self::definitions() as $key => $definition) {
            if ($definition['translatable']) {
                $values[$key] = self::translations($key);
            } elseif ($definition['type'] === 'image') {
                $values[$key] = $media->url(self::get($key));
            } else {
                $values[$key] = self::get($key);
            }
        }

        return $values;
    }

    public static function put(string $key, mixed $value): Setting
    {
        $definition = self::definition($key);
        if ($definition && $definition['translatable']) {
            $current = self::translations($key);
            $incoming = is_array($value) ? $value : ['en' => $value];
            foreach (self::locales() as $locale) {
                if (array_key_exists($locale, $incoming)) {
                    $current[$locale] = $incoming[$locale] === null ? '' : (string) $incoming[$locale];
                }
            }
            $value = json_encode(array_map(fn ($v) => $v ?? '', $current), JSON_UNESCAPED_UNICODE);
        } elseif (is_bool($value)) {
            $value = $value ? '1' : '0';
        }

        $setting = Setting::updateOrCreate(['key' => $key], [
            'value' => $value === null ? null : (string) $value,
            'group' => $definition['group'] ?? 'custom',
            'is_public' => (bool) ($definition['public'] ?? false),
        ]);
        self::clearCache();

        return $setting;
    }

    /** The active theme palette payload used by /layout, Blade and emails. */
    public static function theme(): array
    {
        $presets = config('site.theme.presets');
        $mode = self::get('theme_mode') === 'custom' ? 'custom' : 'preset';
        $preset = array_key_exists((string) self::get('theme_preset'), $presets) ? self::get('theme_preset') : config('site.theme.default_preset');
        $custom = self::get('theme_custom_color');
        $primary = $mode === 'custom' && ThemePalette::isValidHex($custom) ? $custom : $presets[$preset]['primary'];
        $palette = ThemePalette::fromHex($primary);

        return [
            'mode' => $mode,
            'preset' => $preset,
            'primary' => $palette['primary'],
            'scale' => $palette['scale'],
            'on_brand' => $palette['on_brand'],
            'brand_text' => $palette['brand_text'],
            'css' => ThemePalette::cssVariables($palette),
        ];
    }
}

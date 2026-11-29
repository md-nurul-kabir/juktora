<?php

namespace App\Support;

use InvalidArgumentException;

/**
 * Deterministic brand palette generator. Mirrored 1:1 by resources/js/lib/theme.js
 * and verified against tests/fixtures/theme-palettes.json by Pest and Vitest.
 */
class ThemePalette
{
    /** shade => [mix colour, amount]; 600 is the base colour. */
    public const MIX = [
        50 => ['white', 0.95], 100 => ['white', 0.90], 200 => ['white', 0.78], 300 => ['white', 0.60],
        400 => ['white', 0.30], 500 => ['white', 0.12], 600 => [null, 0.0], 700 => ['black', 0.18],
        800 => ['black', 0.36], 900 => ['black', 0.52], 950 => ['black', 0.70],
    ];

    public const BACKGROUND = '#FAFAF7';

    public const DARK_TEXT = '#0B1220';

    public static function isValidHex(?string $hex): bool
    {
        return is_string($hex) && preg_match('/^#[0-9a-fA-F]{6}$/', $hex) === 1;
    }

    /**
     * @return array{primary:string, scale:array<int,string>, on_brand:string, brand_text:string, brand_text_shade:int}
     */
    public static function fromHex(string $hex): array
    {
        if (! self::isValidHex($hex)) {
            throw new InvalidArgumentException("Invalid colour [$hex]; expected #RRGGBB.");
        }

        $base = self::toRgb($hex);
        $scale = [];
        foreach (self::MIX as $shade => [$with, $amount]) {
            $target = $with === 'white' ? [255, 255, 255] : [0, 0, 0];
            $rgb = $with === null ? $base : array_map(
                fn (int $channel, int $to) => (int) round($channel + ($to - $channel) * $amount),
                $base,
                $target,
            );
            $scale[$shade] = self::toHex($rgb);
        }

        $onBrand = self::contrast($scale[600], '#FFFFFF') >= 4.5 ? '#FFFFFF' : self::DARK_TEXT;

        $brandTextShade = 950; // fallback when no 600–900 shade reaches 4.5:1 (e.g. pure white)
        foreach ([600, 700, 800, 900] as $shade) {
            if (self::contrast($scale[$shade], self::BACKGROUND) >= 4.5) {
                $brandTextShade = $shade;
                break;
            }
        }

        return [
            'primary' => strtoupper($hex),
            'scale' => $scale,
            'on_brand' => $onBrand,
            'brand_text' => $scale[$brandTextShade],
            'brand_text_shade' => $brandTextShade,
        ];
    }

    /** CSS custom properties in channel form ("13 148 136") for Tailwind's <alpha-value>. */
    public static function cssVariables(array $palette): string
    {
        $vars = [];
        foreach ($palette['scale'] as $shade => $hex) {
            $vars[] = "--brand-{$shade}: ".self::channels($hex);
        }
        $vars[] = '--on-brand: '.self::channels($palette['on_brand']);
        // Hover goes darker for white text and lighter for dark text, so contrast never drops.
        $vars[] = '--brand-hover: '.self::channels($palette['on_brand'] === '#FFFFFF' ? $palette['scale'][700] : $palette['scale'][500]);
        $vars[] = '--brand-text: '.self::channels($palette['brand_text']);

        return implode('; ', $vars).';';
    }

    public static function channels(string $hex): string
    {
        return implode(' ', self::toRgb($hex));
    }

    public static function contrast(string $a, string $b): float
    {
        $la = self::luminance($a);
        $lb = self::luminance($b);

        return (max($la, $lb) + 0.05) / (min($la, $lb) + 0.05);
    }

    public static function luminance(string $hex): float
    {
        [$r, $g, $b] = array_map(function (int $channel) {
            $c = $channel / 255;

            return $c <= 0.03928 ? $c / 12.92 : (($c + 0.055) / 1.055) ** 2.4;
        }, self::toRgb($hex));

        return 0.2126 * $r + 0.7152 * $g + 0.0722 * $b;
    }

    /** @return array{0:int,1:int,2:int} */
    public static function toRgb(string $hex): array
    {
        $hex = ltrim($hex, '#');

        return [hexdec(substr($hex, 0, 2)), hexdec(substr($hex, 2, 2)), hexdec(substr($hex, 4, 2))];
    }

    public static function toHex(array $rgb): string
    {
        return '#'.strtoupper(implode('', array_map(fn (int $c) => str_pad(dechex(max(0, min(255, $c))), 2, '0', STR_PAD_LEFT), $rgb)));
    }
}

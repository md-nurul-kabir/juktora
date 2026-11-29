<?php

use App\Support\ThemePalette;

$fixture = json_decode(file_get_contents(__DIR__.'/../fixtures/theme-palettes.json'), true);

it('matches the shared palette fixture', function (array $case) {
    $palette = ThemePalette::fromHex($case['input']);
    expect($palette['scale'])->toEqual($case['scale'])
        ->and($palette['on_brand'])->toBe($case['on_brand'])
        ->and($palette['brand_text'])->toBe($case['brand_text']);
})->with(array_map(fn ($c) => [$c], $fixture));

it('has at least ten fixture colours including very light and very dark', function () use ($fixture) {
    $inputs = array_column($fixture, 'input');
    expect(count($inputs))->toBeGreaterThanOrEqual(10)->and($inputs)->toContain('#FFFFFF', '#000000', '#FDE047');
});

it('uses dark text on light colours and white text on dark colours', function () {
    expect(ThemePalette::fromHex('#FDE047')['on_brand'])->toBe('#0B1220')
        ->and(ThemePalette::fromHex('#111827')['on_brand'])->toBe('#FFFFFF')
        ->and(ThemePalette::fromHex('#2563EB')['on_brand'])->toBe('#FFFFFF');
});

it('picks a brand text shade with at least 4.5:1 contrast on the page background', function (string $hex) {
    $palette = ThemePalette::fromHex($hex);
    expect(ThemePalette::contrast($palette['brand_text'], ThemePalette::BACKGROUND))->toBeGreaterThanOrEqual(4.5);
})->with(['#0D9488', '#FDE047', '#F97316', '#E11D48', '#FFFFFF']);

it('keeps the base colour as shade 600 and produces channel css variables', function () {
    $palette = ThemePalette::fromHex('#0d9488');
    expect($palette['scale'][600])->toBe('#0D9488')
        ->and(ThemePalette::cssVariables($palette))->toContain('--brand-600: 13 148 136;')->toContain('--on-brand:')->toContain('--brand-text:');
});

it('validates hex colours', function (string $value, bool $valid) {
    expect(ThemePalette::isValidHex($value))->toBe($valid);
})->with([['#12ab9f', true], ['#12AB9F', true], ['red', false], ['#fff', false], ['#12ab9', false], ['12ab9f', false]]);

it('rejects invalid input', fn () => ThemePalette::fromHex('red'))->throws(InvalidArgumentException::class);

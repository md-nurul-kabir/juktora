<?php

use App\Support\ThemePalette;

// Regenerates tests/fixtures/theme-palettes.json from App\Support\ThemePalette.
// Run: php tests/fixtures/make-theme-palettes.php
require __DIR__.'/../../vendor/autoload.php';

$colours = ['#0D9488', '#059669', '#2563EB', '#4F46E5', '#7C3AED', '#E11D48', '#EA580C', '#475569', '#FDE047', '#F97316', '#FFFFFF', '#000000', '#F5F5F4', '#111827', '#12AB9F'];
$out = [];
foreach ($colours as $hex) {
    $p = ThemePalette::fromHex($hex);
    $out[] = ['input' => $hex, 'scale' => $p['scale'], 'on_brand' => $p['on_brand'], 'brand_text' => $p['brand_text']];
}
file_put_contents(__DIR__.'/theme-palettes.json', json_encode($out, JSON_PRETTY_PRINT)."\n");
echo count($out)." palettes written\n";

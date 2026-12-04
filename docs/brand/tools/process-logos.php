<?php

/**
 * Prepares the supplied logo files for use on the covers (temporary until original SVG/PNG files exist).
 *
 *   php docs/brand/tools/process-logos.php <colour.png> <white.png>
 *
 * - Colour logo: the checkerboard is baked into the pixels (no real alpha), so it is removed with a
 *   "colour to alpha" against white: near-white/grey pixels become transparent, anti-aliased edges keep
 *   partial alpha and their colour is un-mixed from white.
 * - White logo: already has real alpha; it is only cropped.
 * Both are cropped to their content with a small margin and written to docs/brand/logo-*.png.
 */
[$self, $colourPath, $whitePath] = $argv + [null, null, null];
if (! $colourPath || ! $whitePath) {
    fwrite(STDERR, "usage: php process-logos.php <colour.png> <white.png>\n");
    exit(1);
}
$out = dirname(__DIR__);

function bounds(GdImage $im, int $alphaThreshold = 100): array
{
    $w = imagesx($im);
    $h = imagesy($im);
    [$minX, $minY, $maxX, $maxY] = [$w, $h, 0, 0];
    for ($y = 0; $y < $h; $y += 2) {
        for ($x = 0; $x < $w; $x += 2) {
            $a = (imagecolorat($im, $x, $y) >> 24) & 0x7F;
            if ($a < $alphaThreshold) {
                $minX = min($minX, $x); $minY = min($minY, $y); $maxX = max($maxX, $x); $maxY = max($maxY, $y);
            }
        }
    }

    return [$minX, $minY, $maxX, $maxY];
}

function cropTo(GdImage $im, array $b, int $margin, string $path): void
{
    [$x1, $y1, $x2, $y2] = $b;
    $x1 = max(0, $x1 - $margin); $y1 = max(0, $y1 - $margin);
    $x2 = min(imagesx($im) - 1, $x2 + $margin); $y2 = min(imagesy($im) - 1, $y2 + $margin);
    $w = $x2 - $x1 + 1;
    $h = $y2 - $y1 + 1;
    $dst = imagecreatetruecolor($w, $h);
    imagealphablending($dst, false);
    imagesavealpha($dst, true);
    imagefill($dst, 0, 0, imagecolorallocatealpha($dst, 0, 0, 0, 127));
    imagecopy($dst, $im, 0, 0, $x1, $y1, $w, $h);
    imagepng($dst, $path, 9);
    printf("%s  %dx%d\n", basename($path), $w, $h);
}

// --- colour logo: colour-to-alpha against white -------------------------------------------
$src = imagecreatefrompng($colourPath);
$w = imagesx($src);
$h = imagesy($src);
$dst = imagecreatetruecolor($w, $h);
imagealphablending($dst, false);
imagesavealpha($dst, true);
$floor = 0.16; // checkerboard greys (≈ #EDEDED) reach ~0.07–0.10 → fully transparent
for ($y = 0; $y < $h; $y++) {
    for ($x = 0; $x < $w; $x++) {
        $c = imagecolorat($src, $x, $y);
        $r = ($c >> 16) & 255; $g = ($c >> 8) & 255; $b = $c & 255;
        $a = max(255 - $r, 255 - $g, 255 - $b) / 255;      // opacity relative to white
        $alpha = $a <= $floor ? 0 : min(1, ($a - $floor) / (0.85 - $floor));
        if ($alpha <= 0) {
            imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, 0, 0, 0, 127));

            continue;
        }
        // un-mix from white using the raw opacity so edges keep the logo colour
        $un = fn (int $ch) => (int) max(0, min(255, round(($ch - 255 * (1 - $a)) / max($a, 0.01))));
        imagesetpixel($dst, $x, $y, imagecolorallocatealpha($dst, $un($r), $un($g), $un($b), (int) round(127 * (1 - $alpha))));
    }
}
cropTo($dst, bounds($dst), 24, "$out/logo-colour.png");

// --- white logo -----------------------------------------------------------------------------
// The supplied white file has real alpha but speckles/holes in the lettering, so the white version is
// derived from the cleaned colour logo instead: dark-teal (#005564) shapes → white, accent (#009999)
// → the white file's accent cyan (#0AAAB7). The supplied file is only used for that accent colour.
$white = imagecreatefrompng($whitePath); // kept as the colour reference (accent sampled: #0AAAB7)
$accent = [0x0A, 0xAA, 0xB7];
$w2 = imagesx($dst);
$h2 = imagesy($dst);
$inv = imagecreatetruecolor($w2, $h2);
imagealphablending($inv, false);
imagesavealpha($inv, true);
for ($y = 0; $y < $h2; $y++) {
    for ($x = 0; $x < $w2; $x++) {
        $c = imagecolorat($dst, $x, $y);
        $a = ($c >> 24) & 0x7F;
        if ($a >= 127) {
            imagesetpixel($inv, $x, $y, imagecolorallocatealpha($inv, 0, 0, 0, 127));

            continue;
        }
        $g = ($c >> 8) & 255; // primary ≈ 0x55, accent ≈ 0x99
        $t = max(0, min(1, ($g - 100) / 45));
        [$r, $gg, $b] = array_map(fn ($ch) => (int) round(255 + ($ch - 255) * $t), $accent);
        imagesetpixel($inv, $x, $y, imagecolorallocatealpha($inv, $r, $gg, $b, $a));
    }
}
cropTo($inv, bounds($inv), 24, "$out/logo-white.png");

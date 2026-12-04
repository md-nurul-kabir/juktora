<?php

/**
 * BD Knitwears portfolio screenshots: removes the faint grey box / smudges around the logo
 * (near-white, low-saturation pixels inside the logo area become pure white like the header).
 *
 *   php docs/brand/tools/clean-bdknitwears.php <home.png> <hoodies.png> <featured.png> <outDir>
 */
[$self, $home, $hoodies, $featured, $outDir] = $argv + [null, null, null, null, null];
@mkdir($outDir, 0777, true);

function whiten(GdImage $im, int $x1, int $y1, int $x2, int $y2): int
{
    $white = imagecolorallocate($im, 255, 255, 255);
    $n = 0;
    for ($y = $y1; $y <= $y2; $y++) {
        for ($x = $x1; $x <= $x2; $x++) {
            $c = imagecolorat($im, $x, $y);
            $r = ($c >> 16) & 255; $g = ($c >> 8) & 255; $b = $c & 255;
            if (min($r, $g, $b) >= 0xE6 && max($r, $g, $b) - min($r, $g, $b) <= 14 && ($r !== 255 || $g !== 255 || $b !== 255)) {
                imagesetpixel($im, $x, $y, $white);
                $n++;
            }
        }
    }

    return $n;
}

$jobs = [
    [$home, 'bdk-home.png', [[168, 42, 335, 156]]],
    [$hoodies, 'bdk-article.png', [[195, 2, 445, 105]]],
    [$featured, 'bdk-featured-raw.png', [[195, 0, 345, 88]]],
];
foreach ($jobs as [$in, $name, $boxes]) {
    $im = imagecreatefrompng($in);
    $count = 0;
    foreach ($boxes as $b) {
        $count += whiten($im, ...$b);
    }
    imagepng($im, "$outDir/$name", 9);
    printf("%-22s %dx%d  whitened %d px\n", $name, imagesx($im), imagesy($im), $count);
}

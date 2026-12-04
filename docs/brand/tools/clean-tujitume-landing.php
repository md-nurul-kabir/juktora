<?php

/**
 * Cleans the Tujitume landing screenshot for the portfolio:
 * - crops above the location dropdown (it hides parts of the chips and photo cards, which cannot be recovered)
 * - clears the typed location ("tottenham") and shows a placeholder instead
 * - removes a stray red pixel artifact in the hero
 * - extends the bottom with clean background texture (tiled from an empty band) for breathing room
 *
 *   php docs/brand/tools/clean-tujitume-landing.php <landing.png> <out.png>
 */
[$self, $in, $out] = $argv + [null, null, null];
$src = imagecreatefrompng($in);

$cropH = 483;           // the search bar ends at y=482; the dropdown starts at y=483
$band = [392, 420];     // empty textured background between intro text and search bar
$extra = 84;            // breathing room added at the bottom
$W = imagesx($src);

$dst = imagecreatetruecolor($W, $cropH + $extra);
imagecopy($dst, $src, 0, 0, 0, 0, $W, $cropH);
$bh = $band[1] - $band[0];
for ($y = $cropH; $y < $cropH + $extra; $y += $bh) {
    imagecopy($dst, $src, 0, $y, 0, $band[0], $W, min($bh, $cropH + $extra - $y));
}

// stray red dot near (603, 146): repaint from the neighbouring background
$bg = imagecolorat($src, 596, 146);
imagefilledrectangle($dst, 599, 142, 608, 151, $bg);

// clear the typed location and draw a placeholder like the other fields
imagefilledrectangle($dst, 571, 438, 900, 468, imagecolorallocate($dst, 255, 255, 255));
$font = 'C:/Windows/Fonts/segoeui.ttf';
if (is_file($font)) {
    imagettftext($dst, 11.5, 0, 573, 459, imagecolorallocate($dst, 0x9C, 0xA3, 0xAF), $font, 'Location');
}

imagepng($dst, $out, 9);
printf("%s  %dx%d\n", basename($out), imagesx($dst), imagesy($dst));

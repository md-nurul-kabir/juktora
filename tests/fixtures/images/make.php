<?php

/**
 * Reproducible upload fixtures (GD only). Run: php tests/fixtures/images/make.php
 * Writes into tests/fixtures/images/ (and is also called from the Pest suite).
 */
function juktora_make_fixtures(string $dir): void
{
    @mkdir($dir, 0777, true);

    $canvas = function (int $w, int $h, array $rgb = [13, 148, 136]) {
        $im = imagecreatetruecolor($w, $h);
        imagefill($im, 0, 0, imagecolorallocate($im, ...$rgb));
        $white = imagecolorallocate($im, 255, 255, 255);
        imagefilledrectangle($im, (int) ($w * .1), (int) ($h * .1), (int) ($w * .4), (int) ($h * .4), $white);

        return $im;
    };

    $im = $canvas(1200, 800);
    imagejpeg($im, "$dir/valid.jpg", 85);
    imagepng($canvas(900, 600, [79, 70, 229]), "$dir/valid.png");
    imagewebp($canvas(900, 600, [225, 29, 72]), "$dir/valid.webp", 85);
    imagejpeg($canvas(4000, 3000), "$dir/large-4000x3000.jpg", 80);
    imagepng($canvas(512, 512), "$dir/favicon.png");

    // Landscape 400x200 JPEG with EXIF Orientation=6 (rotate 90° CW) + a GPS IFD.
    ob_start();
    imagejpeg($canvas(400, 200, [234, 88, 12]), null, 90);
    $jpeg = ob_get_clean();
    $exif = juktora_exif_segment();
    file_put_contents("$dir/exif-rotated.jpg", substr($jpeg, 0, 2).$exif.substr($jpeg, 2));

    // Oversize (> 5 MB): noise PNG that cannot compress.
    $w = 1400;
    $h = 1400;
    $noise = imagecreatetruecolor($w, $h);
    mt_srand(42);
    for ($y = 0; $y < $h; $y++) {
        for ($x = 0; $x < $w; $x++) {
            imagesetpixel($noise, $x, $y, mt_rand(0, 0xFFFFFF));
        }
    }
    imagepng($noise, "$dir/oversize.png", 0);

    file_put_contents("$dir/text-renamed.jpg", "This is plain text pretending to be a JPEG.\n");
    file_put_contents("$dir/zero-byte.jpg", '');
    file_put_contents("$dir/corrupt.jpg", substr($jpeg, 0, 120));

    file_put_contents("$dir/logo.svg", '<svg xmlns="http://www.w3.org/2000/svg" width="160" height="40" viewBox="0 0 160 40"><rect width="160" height="40" rx="8" fill="#0D9488"/><text x="16" y="27" font-family="Arial" font-size="20" fill="#fff">JUKTORA</text></svg>');
    file_put_contents("$dir/malicious.svg", '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" onload="alert(1)" width="10" height="10"><script>alert(document.cookie)</script><image xlink:href="https://evil.example/x.png" width="10" height="10"/><a href="javascript:alert(2)"><rect width="10" height="10" fill="red" onclick="alert(3)"/></a></svg>');

    // ICO container holding a 32x32 PNG.
    ob_start();
    imagepng($canvas(32, 32));
    $png = ob_get_clean();
    file_put_contents("$dir/favicon.ico", pack('vvv', 0, 1, 1).pack('CCCCvvVV', 32, 32, 0, 0, 1, 32, strlen($png), 22).$png);
}

/** Minimal big-endian EXIF APP1: IFD0 {Orientation=6, GPSInfo→IFD{LatRef 'N', Lat 23/1}} */
function juktora_exif_segment(): string
{
    $tiff = "MM\x00\x2A".pack('N', 8);
    // IFD0 at 8: 2 entries
    $gpsOffset = 8 + 2 + 2 * 12 + 4; // = 38
    $ifd0 = pack('n', 2)
        .pack('nnN', 0x0112, 3, 1).pack('nn', 6, 0)
        .pack('nnNN', 0x8825, 4, 1, $gpsOffset)
        .pack('N', 0);
    // GPS IFD: 2 entries; rational stored after the IFD
    $ratOffset = $gpsOffset + 2 + 2 * 12 + 4;
    $gps = pack('n', 2)
        .pack('nnN', 0x0001, 2, 2)."N\x00\x00\x00"
        .pack('nnNN', 0x0002, 5, 3, $ratOffset)
        .pack('N', 0)
        .pack('NNNNNN', 23, 1, 48, 1, 0, 1);
    $payload = "Exif\x00\x00".$tiff.$ifd0.$gps;

    return "\xFF\xE1".pack('n', strlen($payload) + 2).$payload;
}

if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === realpath(__FILE__)) {
    juktora_make_fixtures(__DIR__);
    foreach (glob(__DIR__.'/*.*') as $file) {
        if (! str_ends_with($file, '.php')) {
            printf("%-22s %8d bytes\n", basename($file), filesize($file));
        }
    }
    $e = @exif_read_data(__DIR__.'/exif-rotated.jpg');
    echo 'exif-rotated.jpg orientation=', $e['Orientation'] ?? 'none', ' gps=', isset($e['GPSLatitudeRef']) ? 'yes' : 'no', "\n";
}

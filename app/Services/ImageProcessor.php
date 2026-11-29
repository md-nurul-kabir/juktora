<?php

namespace App\Services;

use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use Intervention\Image\Interfaces\ImageInterface;

/**
 * Auto-orients (EXIF), strips metadata (GD re-encode), downscales the longest
 * edge and builds thumbnails. Keeps the original format (jpg/png/webp).
 */
class ImageProcessor
{
    private ImageManager $manager;

    public function __construct()
    {
        $this->manager = new ImageManager(new Driver, autoOrientation: true, strip: true);
    }

    /** @return array{main:string, thumb:?string, width:int, height:int} encoded binaries + size */
    public function process(string $sourcePath, string $extension, ?int $maxEdge = null, ?int $thumbWidth = null): array
    {
        $this->raiseMemoryLimit();
        $maxEdge ??= (int) config('site.media.max_edge');

        $image = $this->manager->read($sourcePath);
        $image->scaleDown($maxEdge, $maxEdge);
        $main = $this->encode($image, $extension);
        $width = $image->width();
        $height = $image->height();

        $thumb = null;
        if ($thumbWidth) {
            $thumbImage = $this->manager->read($main);
            $thumbImage->scaleDown(width: $thumbWidth);
            $thumb = $this->encode($thumbImage, $extension);
        }

        return ['main' => $main, 'thumb' => $thumb, 'width' => $width, 'height' => $height];
    }

    private function encode(ImageInterface $image, string $extension): string
    {
        return (string) match ($extension) {
            'png' => $image->toPng(),
            'webp' => $image->toWebp(quality: 85),
            default => $image->toJpeg(quality: 85, progressive: true),
        };
    }

    private function raiseMemoryLimit(): void
    {
        $limit = ini_get('memory_limit');
        if ($limit !== '-1' && $this->bytes((string) $limit) < 512 * 1024 * 1024) {
            @ini_set('memory_limit', '512M');
        }
    }

    private function bytes(string $value): int
    {
        $number = (int) $value;

        return match (strtolower(substr(trim($value), -1))) {
            'g' => $number * 1024 ** 3,
            'm' => $number * 1024 ** 2,
            'k' => $number * 1024,
            default => $number,
        };
    }
}

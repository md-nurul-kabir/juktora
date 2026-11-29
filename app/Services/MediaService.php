<?php

namespace App\Services;

use App\Rules\ValidImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * All uploads go through here: validated files are processed (orient, strip EXIF,
 * downscale, thumbnail), stored under a random ULID name on the public disk, and
 * replaced/deleted together with their thumbnails.
 */
class MediaService
{
    public function __construct(private readonly ImageProcessor $processor, private readonly SvgSanitizer $svg) {}

    /**
     * @return array{path:string, thumb_path:?string, width:?int, height:?int}
     */
    public function storeImage(UploadedFile $file, string $dir, bool $thumbnail = false): array
    {
        $disk = Storage::disk('public');
        $source = $file->getRealPath();
        $mime = ValidImage::detectMime($source);
        $dir = trim($dir, '/');
        $name = Str::lower((string) Str::ulid());

        if ($mime === 'image/svg+xml') {
            $clean = $this->svg->sanitize((string) file_get_contents($source));
            abort_if($clean === null, 422, __('media.invalid_svg'));
            $path = "$dir/$name.svg";
            $disk->put($path, $clean);

            return ['path' => $path, 'thumb_path' => null, 'width' => null, 'height' => null];
        }

        if (in_array($mime, ValidImage::ICO, true)) {
            $path = "$dir/$name.ico";
            $disk->put($path, (string) file_get_contents($source));

            return ['path' => $path, 'thumb_path' => null, 'width' => null, 'height' => null];
        }

        $extension = ValidImage::RASTER[$mime] ?? 'jpg';
        $result = $this->processor->process($source, $extension, null, $thumbnail ? (int) config('site.media.thumb_width') : null);

        $path = "$dir/$name.$extension";
        $disk->put($path, $result['main']);
        $thumbPath = null;
        if ($result['thumb'] !== null) {
            $thumbPath = "$dir/thumbs/$name.$extension";
            $disk->put($thumbPath, $result['thumb']);
        }

        return ['path' => $path, 'thumb_path' => $thumbPath, 'width' => $result['width'], 'height' => $result['height']];
    }

    /** Stores the image and returns only the path (single-image fields). */
    public function store(UploadedFile $file, string $dir): string
    {
        return $this->storeImage($file, $dir)['path'];
    }

    /** Store new → caller persists → old file deleted by the caller via delete() after commit. */
    public function replace(?string $old, UploadedFile $new, string $dir): string
    {
        $path = $this->store($new, $dir);
        $this->delete($old);

        return $path;
    }

    public function delete(?string ...$paths): void
    {
        $paths = array_values(array_filter($paths));
        if ($paths) {
            Storage::disk('public')->delete($paths);
        }
    }

    public function url(?string $path): ?string
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}

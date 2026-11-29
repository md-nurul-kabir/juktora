<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;

class MediaService
{
    public function store(UploadedFile $file, string $dir): string
    {
        return $file->store($dir, 'public');
    }

    public function replace(?string $old, UploadedFile $new, string $dir): string
    {
        $path = $this->store($new, $dir);
        $this->delete($old);

        return $path;
    }

    public function delete(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    public function url(?string $path): ?string
    {
        if (! $path) {
            return null;
        }

        // Local image URLs must stay on the current origin, including the
        // development port, rather than using a stale APP_URL host.
        if (config('filesystems.disks.public.driver') === 'local') {
            return URL::signedRoute('media.local', ['path' => $path], null, false);
        }

        return Storage::disk('public')->url($path);
    }
}

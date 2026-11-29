<?php

namespace App\Actions\Pages;

use App\Models\SitePage;
use App\Services\MediaService;
use Illuminate\Http\UploadedFile;
use Throwable;

class UpdatePageHeroImage
{
    public function __construct(private readonly MediaService $media) {}

    /** Pass null to remove the hero image. */
    public function handle(SitePage $page, ?UploadedFile $image): SitePage
    {
        $old = $page->hero_image;
        $new = $image ? $this->media->store($image, 'pages') : null;
        try {
            $page->forceFill(['hero_image' => $new])->save();
        } catch (Throwable $e) {
            $this->media->delete($new);

            throw $e;
        }
        $this->media->delete($old);

        return $page;
    }
}

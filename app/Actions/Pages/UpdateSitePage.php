<?php

namespace App\Actions\Pages;

use App\Data\SitePageData;
use App\Models\SitePage;

class UpdateSitePage
{
    public function handle(string $slug, SitePageData $data): SitePage
    {
        $page = SitePage::firstOrNew(['slug' => $slug]);
        $page->fill($data->toArray());
        $page->save();

        return $page;
    }
}

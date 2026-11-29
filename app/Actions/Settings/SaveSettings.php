<?php

namespace App\Actions\Settings;

use App\Support\SiteSettings;
use Illuminate\Support\Facades\DB;

class SaveSettings
{
    /** @param array<string,mixed> $values validated registry values (images excluded) */
    public function handle(array $values): array
    {
        DB::transaction(function () use ($values) {
            foreach ($values as $key => $value) {
                SiteSettings::put($key, $value);
            }
        });
        SiteSettings::clearCache();

        return SiteSettings::adminValues();
    }
}

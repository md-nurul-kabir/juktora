<?php

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;

it('returns public settings as a plain payload', function () {
    Cache::flush();

    Setting::create([
        'key' => 'site_name',
        'value' => 'BD Knitwears',
        'group' => 'general',
        'is_public' => true,
    ]);

    Setting::create([
        'key' => 'support_email',
        'value' => 'support@example.com',
        'group' => 'general',
        'is_public' => false,
    ]);

    $this->getJson('/api/v1/settings')
        ->assertOk()
        ->assertJsonPath('message', 'Public settings fetched successfully.')
        ->assertJsonPath('data.site_name', 'BD Knitwears');
});

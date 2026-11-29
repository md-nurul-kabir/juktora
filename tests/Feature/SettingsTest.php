<?php

use App\Models\Setting;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public', ['url' => 'http://localhost/storage']));

it('derives the image upload allow-list from the registry', function () {
    expect(SiteSettings::imageKeys())->toEqual(collect(config('site.settings'))->where('type', 'image')->pluck('key')->values()->all())
        ->and(SiteSettings::imageKeys())->toEqual(['site_logo', 'site_logo_dark', 'favicon', 'og_image']);
});

it('returns only public, localized settings with defaults applied', function () {
    $en = $this->getJson('/api/v1/settings')->assertOk()->json('data');
    $bn = $this->getJson('/api/v1/settings?lang=bn')->json('data');

    expect($en)->not->toHaveKeys(['notification_email', 'autoreply_subject', 'autoreply_body', 'mail_from_name'])
        ->and($en['site_name'])->toBe('Juktora Technologies')
        ->and($en['site_tagline'])->toBe('Built on Logic. Driven by Progress')
        ->and($bn['site_tagline'])->toBe('যুক্তিতে গড়া, অগ্রগতিতে চালিত।')
        ->and($en['site_logo'])->toBeNull()
        ->and($en['email'])->toBe('rana.nurul.kabir66@gmail.com')
        ->and($en['phone'])->toBe('+880 1408512395')
        ->and($en['whatsapp'])->toBe('01933190565')
        ->and($en['address'])->toBe('Monoara Housing, Pallabi, Dhaka, Bangladesh');
});

it('rejects unknown keys and invalid values', function () {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['nope' => 'x']])->assertStatus(422);
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['email' => 'not-an-email']])->assertStatus(422)->assertJsonValidationErrors('values.email');
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['site_logo' => 'x.png']])->assertStatus(422);
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['header_cta_link' => 'javascript:alert(1)']])->assertStatus(422);
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['header_cta_link' => '/contact']])->assertOk();
});

it('stores translatable settings as {en,bn} and returns them localized publicly', function () {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['site_tagline' => t('Logic first', 'আগে যুক্তি')]])->assertOk();

    expect(json_decode(Setting::where('key', 'site_tagline')->value('value'), true))->toBe(['en' => 'Logic first', 'bn' => 'আগে যুক্তি']);
    asAdmin()->getJson('/api/v1/admin/settings')->assertJsonPath('data.values.site_tagline', ['en' => 'Logic first', 'bn' => 'আগে যুক্তি']);
    $this->getJson('/api/v1/settings', ['X-Locale' => 'bn'])->assertJsonPath('data.site_tagline', 'আগে যুক্তি');
});

it('falls back to English for an empty Bengali setting', function () {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['site_tagline' => t('Only English', '')]])->assertOk();
    $this->getJson('/api/v1/settings?lang=bn')->assertJsonPath('data.site_tagline', 'Only English');
});

it('clears the public settings cache on every write path', function () {
    $this->getJson('/api/v1/settings');
    expect(Cache::has(SiteSettings::CACHE_KEY))->toBeTrue();
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['site_name' => 'New name']])->assertOk();
    $this->getJson('/api/v1/settings')->assertJsonPath('data.site_name', 'New name');

    asAdmin()->postJson('/api/v1/admin/settings/image', ['key' => 'site_logo', 'image' => upload('valid.png')])->assertCreated();
    expect($this->getJson('/api/v1/settings')->json('data.site_logo'))->toStartWith('http://localhost/storage/branding/');

    asAdmin()->deleteJson('/api/v1/admin/settings/image/site_logo')->assertOk();
    expect($this->getJson('/api/v1/settings')->json('data.site_logo'))->toBeNull();
});

it('provides schema, values and custom settings to admins, and blocks editors', function () {
    asAdmin()->getJson('/api/v1/admin/settings')->assertOk()->assertJsonStructure(['data' => ['schema' => ['general', 'branding', 'appearance', 'hero', 'contact', 'social', 'email', 'footer', 'seo', 'features'], 'values', 'custom', 'presets', 'theme']]);
    asEditor()->getJson('/api/v1/admin/settings')->assertForbidden();
    asEditor()->putJson('/api/v1/admin/settings', ['values' => ['site_name' => 'x']])->assertForbidden();
});

it('manages advanced custom key/value settings', function () {
    $id = asAdmin()->postJson('/api/v1/admin/settings/custom', ['key' => 'analytics_id', 'value' => 'G-123', 'is_public' => true])->assertCreated()->json('data.id');
    asAdmin()->postJson('/api/v1/admin/settings/custom', ['key' => 'site_name', 'value' => 'x'])->assertStatus(422);
    asAdmin()->putJson("/api/v1/admin/settings/custom/$id", ['value' => 'G-456', 'is_public' => false])->assertOk()->assertJsonPath('data.value', 'G-456');
    asAdmin()->deleteJson("/api/v1/admin/settings/custom/$id")->assertOk();
    expect(Setting::find($id))->toBeNull();
});

it('updates the admin password', function () {
    $user = admin();
    $this->actingAs($user)->postJson('/api/v1/admin/update-password', ['old_password' => 'wrong', 'new_password' => 'NewPassword1!', 'new_password_confirmation' => 'NewPassword1!'])->assertStatus(422);
    $this->actingAs($user)->postJson('/api/v1/admin/update-password', ['old_password' => 'password', 'new_password' => 'NewPassword1!', 'new_password_confirmation' => 'NewPassword1!'])->assertOk();
});

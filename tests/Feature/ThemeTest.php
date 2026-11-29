<?php

use App\Support\SiteSettings;

it('serves the teal preset by default', function () {
    $this->getJson('/api/v1/layout')->assertOk()
        ->assertJsonPath('data.theme.mode', 'preset')
        ->assertJsonPath('data.theme.preset', 'teal')
        ->assertJsonPath('data.theme.primary', '#0D9488')
        ->assertJsonStructure(['data' => ['theme' => ['scale' => ['50', '600', '950'], 'on_brand', 'brand_text']]]);
});

it('follows the selected preset and custom colour', function () {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['theme_mode' => 'preset', 'theme_preset' => 'indigo']])->assertOk()->assertJsonPath('data.theme.primary', '#4F46E5');
    $this->getJson('/api/v1/layout')->assertJsonPath('data.theme.primary', '#4F46E5');

    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['theme_mode' => 'custom', 'theme_custom_color' => '#FDE047']])->assertOk();
    $this->getJson('/api/v1/layout')->assertJsonPath('data.theme.primary', '#FDE047')->assertJsonPath('data.theme.on_brand', '#0B1220');

    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['theme_mode' => 'preset', 'theme_preset' => 'teal']])->assertOk();
    $this->getJson('/api/v1/layout')->assertJsonPath('data.theme.primary', '#0D9488');
});

it('validates the custom colour', function (string $value, int $status) {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['theme_custom_color' => $value]])->assertStatus($status);
})->with([['#12ab9f', 200], ['red', 422], ['#fff', 422], ['#12ab9', 422]]);

it('requires a colour when switching to custom mode', function () {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['theme_mode' => 'custom']])->assertStatus(422)->assertJsonValidationErrors('values.theme_custom_color');
});

it('rejects unknown presets', function () {
    asAdmin()->putJson('/api/v1/admin/settings', ['values' => ['theme_preset' => 'neon']])->assertStatus(422);
});

it('inlines the brand css variables and theme-color into the SPA shell', function () {
    $this->get('/')->assertOk()->assertSee('--brand-600: 13 148 136;', false)->assertSee('<meta name="theme-color" content="#0D9488">', false);
    SiteSettings::put('theme_mode', 'custom');
    SiteSettings::put('theme_custom_color', '#4F46E5');
    $this->get('/about')->assertSee('--brand-600: 79 70 229;', false);
});

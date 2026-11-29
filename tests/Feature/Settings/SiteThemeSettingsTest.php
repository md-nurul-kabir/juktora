<?php

use App\Models\Setting;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

it('keeps the existing green theme as default and publishes available themes', function () {
    $this->getJson('/api/v1/layout')->assertOk()
        ->assertJsonPath('data.settings.site_theme', 'classic')
        ->assertJsonPath('data.themes.classic.name', 'Classic Green')
        ->assertJsonPath('data.themes.ocean.name', 'Ocean Blue')
        ->assertJsonPath('data.themes.custom.name', 'Custom colors');
});

it('lets an admin save a preset or custom site palette', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->getJson('/api/v1/admin/settings')->assertOk()
        ->assertJsonPath('data.themes.terracotta.name', 'Warm Terracotta')
        ->assertJsonFragment(['key' => 'site_theme', 'type' => 'theme']);

    $this->actingAs($admin)->putJson('/api/v1/admin/settings', [
        'values' => [
            'site_theme' => 'custom',
            'theme_primary' => '#0f766e',
            'theme_background' => '#f0fdfa',
            'theme_surface' => '#ffffff',
            'theme_text' => '#12312d',
            'theme_footer' => '#082f2b',
        ],
    ])->assertOk();

    expect(Setting::where('key', 'site_theme')->value('value'))->toBe('custom')
        ->and(Setting::where('key', 'theme_primary')->value('value'))->toBe('#0f766e');

    $this->getJson('/api/v1/layout')->assertOk()
        ->assertJsonPath('data.settings.site_theme', 'custom')
        ->assertJsonPath('data.settings.theme_primary', '#0f766e');
});

it('rejects invalid custom theme colors', function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');

    $this->actingAs($admin)->putJson('/api/v1/admin/settings', [
        'values' => ['theme_primary' => 'not-a-color'],
    ])->assertUnprocessable()->assertJsonValidationErrors('values.theme_primary');
});

<?php

use App\Models\Client;
use Illuminate\Support\Facades\Storage;

it('reports a missing storage symlink', function () {
    $dir = sys_get_temp_dir().'/jt-public-'.uniqid();
    mkdir($dir);
    $this->artisan('site:doctor', ['--public-path' => $dir])->expectsOutputToContain('php artisan storage:link')->assertExitCode(1);
    rmdir($dir);
});

it('passes the storage check when public/storage exposes the disk', function () {
    $this->artisan('site:doctor')->expectsOutputToContain('public/storage links to storage/app/public');
});

it('flags sign-in and cookie domains left on another domain in production', function () {
    app()->detectEnvironment(fn () => 'production');
    config(['app.url' => 'https://juktora.tech', 'app.debug' => false, 'sanctum.stateful' => ['juktora.com', 'www.juktora.com'], 'session.domain' => '.juktora.com']);
    $this->artisan('site:doctor')
        ->expectsOutputToContain('Set SANCTUM_STATEFUL_DOMAINS=juktora.tech,www.juktora.tech')
        ->expectsOutputToContain('Set SESSION_DOMAIN=.juktora.tech')
        ->assertExitCode(1);
});

it('accepts sign-in and cookie domains that match APP_URL in production', function () {
    app()->detectEnvironment(fn () => 'production');
    config(['app.url' => 'https://www.juktora.tech', 'sanctum.stateful' => ['juktora.tech', 'www.juktora.tech'], 'session.domain' => '.juktora.tech']);
    $this->artisan('site:doctor')
        ->expectsOutputToContain('SANCTUM_STATEFUL_DOMAINS includes www.juktora.tech')
        ->expectsOutputToContain('SESSION_DOMAIN .juktora.tech matches www.juktora.tech')
        ->doesntExpectOutputToContain('Set SANCTUM_STATEFUL_DOMAINS')
        ->doesntExpectOutputToContain('Set SESSION_DOMAIN');
});

it('prunes orphaned media files (with dry run)', function () {
    Storage::fake('public');
    Storage::disk('public')->put('clients/keep.png', 'x');
    Storage::disk('public')->put('clients/orphan.png', 'x');
    Client::factory()->create(['logo' => 'clients/keep.png']);

    $this->artisan('media:prune', ['--dry-run' => true])->expectsOutputToContain('[dry-run] clients/orphan.png')->assertSuccessful();
    Storage::disk('public')->assertExists('clients/orphan.png');

    $this->artisan('media:prune')->assertSuccessful();
    Storage::disk('public')->assertMissing('clients/orphan.png');
    Storage::disk('public')->assertExists('clients/keep.png');
});

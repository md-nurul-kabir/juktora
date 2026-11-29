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

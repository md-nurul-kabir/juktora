<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

uses(TestCase::class, RefreshDatabase::class)->in('Feature');
uses(TestCase::class)->in('Unit');

require_once __DIR__.'/fixtures/images/make.php';

function seedRoles(): void
{
    (new RolePermissionSeeder)->run();
}

function admin(): User
{
    seedRoles();

    return tap(User::factory()->create(), fn ($u) => $u->assignRole('admin'));
}

function editor(): User
{
    seedRoles();

    return tap(User::factory()->create(), fn ($u) => $u->assignRole('editor'));
}

function asAdmin(): TestCase
{
    return test()->actingAs(admin());
}

function asEditor(): TestCase
{
    return test()->actingAs(editor());
}

/** A copy of a generated fixture as an UploadedFile (with an optional fake client name/MIME). */
function upload(string $name, ?string $clientName = null, ?string $mime = null): UploadedFile
{
    $dir = __DIR__.'/fixtures/images';
    if (! file_exists("$dir/valid.jpg")) {
        juktora_make_fixtures($dir);
    }
    $tmp = tempnam(sys_get_temp_dir(), 'jt');
    copy("$dir/$name", $tmp);

    return new UploadedFile($tmp, $clientName ?? $name, $mime, null, true);
}

/** {en, bn} helper */
function t(?string $en, ?string $bn = null): array
{
    return ['en' => $en, 'bn' => $bn];
}

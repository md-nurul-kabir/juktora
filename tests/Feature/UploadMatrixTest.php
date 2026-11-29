<?php

use App\Models\Client;
use App\Models\Post;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\TeamMember;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public', ['url' => 'http://localhost/storage']));

/**
 * Every upload flow: [upload(user, file) → response, current stored path(), svg allowed, editor allowed, makes thumbnail]
 */
function flows(): array
{
    $json = ['Accept' => 'application/json'];
    $setting = fn (string $key) => [
        fn (User $u, UploadedFile $f) => test()->actingAs($u)->post('/api/v1/admin/settings/image', ['key' => $key, 'image' => $f], $json),
        fn () => Setting::where('key', $key)->value('value'),
        in_array($key, ['site_logo', 'site_logo_dark', 'favicon'], true), false, false,
    ];

    return [
        'site logo' => $setting('site_logo'),
        'dark logo' => $setting('site_logo_dark'),
        'favicon' => $setting('favicon'),
        'og image' => $setting('og_image'),
        'project image' => [
            function (User $u, UploadedFile $f) use ($json) {
                $project = Project::first() ?? Project::factory()->create();

                return test()->actingAs($u)->post("/api/v1/admin/projects/{$project->id}/images", ['image' => $f], $json);
            },
            fn () => ProjectImage::latest('id')->value('path'), false, true, true,
        ],
        'team photo' => [
            function (User $u, UploadedFile $f) use ($json) {
                $member = TeamMember::first();

                return $member
                    ? test()->actingAs($u)->post("/api/v1/admin/team/{$member->id}", ['_method' => 'PUT', 'photo' => $f], $json)
                    : test()->actingAs($u)->post('/api/v1/admin/team', ['name' => t('A'), 'position' => t('B'), 'photo' => $f], $json);
            },
            fn () => TeamMember::value('photo'), false, true, false,
        ],
        'client logo' => [
            function (User $u, UploadedFile $f) use ($json) {
                $client = Client::first();

                return $client
                    ? test()->actingAs($u)->post("/api/v1/admin/clients/{$client->id}", ['_method' => 'PUT', 'logo' => $f], $json)
                    : test()->actingAs($u)->post('/api/v1/admin/clients', ['name' => 'Acme', 'logo' => $f], $json);
            },
            fn () => Client::value('logo'), false, true, false,
        ],
        'page hero image' => [
            fn (User $u, UploadedFile $f) => test()->actingAs($u)->post('/api/v1/admin/pages/about/hero-image', ['image' => $f], $json),
            fn () => SitePage::where('slug', 'about')->value('hero_image'), false, true, false,
        ],
        'post cover' => [
            function (User $u, UploadedFile $f) use ($json) {
                $post = Post::first();

                return $post
                    ? test()->actingAs($u)->post("/api/v1/admin/posts/{$post->id}", ['_method' => 'PUT', 'cover_image' => $f], $json)
                    : test()->actingAs($u)->post('/api/v1/admin/posts', ['title' => t('P'), 'body' => t('<p>x</p>'), 'status' => 'draft', 'cover_image' => $f], $json);
            },
            fn () => Post::value('cover_image'), false, true, false,
        ],
        'editor inline image' => [
            fn (User $u, UploadedFile $f) => test()->actingAs($u)->post('/api/v1/admin/uploads/image', ['image' => $f], $json),
            fn () => collect(Storage::disk('public')->allFiles('editor'))->last(), false, true, false,
        ],
    ];
}

dataset('flows', fn () => collect(flows())->map(fn ($flow, $name) => [$name])->all());

function flow(string $name): array
{
    return flows()[$name];
}

it('stores valid jpg, png and webp files and returns a URL', function (string $name) {
    [$upload, $path] = flow($name);
    foreach (['valid.jpg' => 'jpg', 'valid.png' => 'png', 'valid.webp' => 'webp'] as $file => $ext) {
        $upload(admin(), upload($file))->assertSuccessful();
        $stored = $path();
        expect($stored)->toEndWith(".$ext");
        Storage::disk('public')->assertExists($stored);
        expect(Storage::disk('public')->url($stored))->toStartWith('http://localhost/storage/');
        expect(basename($stored))->toMatch('/^[0-9a-z]{26}\.'.$ext.'$/'); // ULID name, not the client name
    }
})->with('flows');

it('downscales large images to 2000px (and builds an 800px thumbnail where applicable)', function (string $name) {
    [$upload, $path, , , $thumb] = flow($name);
    $upload(admin(), upload('large-4000x3000.jpg'))->assertSuccessful();
    [$w, $h] = getimagesize(Storage::disk('public')->path($path()));
    expect(max($w, $h))->toBe(2000);
    if ($thumb) {
        expect(getimagesize(Storage::disk('public')->path(ProjectImage::latest('id')->value('thumb_path')))[0])->toBe(800);
    }
})->with('flows');

it('saves EXIF-rotated photos upright and strips EXIF/GPS', function (string $name) {
    [$upload, $path] = flow($name);
    $upload(admin(), upload('exif-rotated.jpg'))->assertSuccessful();
    $file = Storage::disk('public')->path($path());
    [$w, $h] = getimagesize($file);
    expect([$w, $h])->toBe([200, 400]);
    $exif = @exif_read_data($file) ?: [];
    expect($exif)->not->toHaveKey('GPSLatitudeRef')->not->toHaveKey('Orientation');
})->with('flows');

it('rejects oversize, wrong-type, corrupt and zero-byte files with a friendly 422', function (string $name) {
    [$upload] = flow($name);
    foreach (['oversize.png', 'text-renamed.jpg', 'corrupt.jpg', 'zero-byte.jpg'] as $file) {
        $response = $upload(admin(), upload($file, mime: 'image/jpeg'));
        $response->assertStatus(422)->assertJsonStructure(['message', 'errors']);
        expect($response->json('message'))->not->toContain('Exception');
    }
})->with('flows');

it('accepts SVG only for the logo and favicon and sanitises malicious SVG', function (string $name) {
    [$upload, $path, $svgAllowed] = flow($name);
    $response = $upload(admin(), upload('malicious.svg'));
    if (! $svgAllowed) {
        $response->assertStatus(422);

        return;
    }
    $response->assertSuccessful();
    $svg = Storage::disk('public')->get($path());
    expect($svg)->toContain('<svg')->not->toContain('<script')->not->toContain('onload')->not->toContain('onclick')
        ->not->toContain('javascript:')->not->toContain('evil.example');
    $upload(admin(), upload('logo.svg'))->assertSuccessful();
})->with('flows');

it('deletes the old file (and thumbnail) when an image is replaced', function (string $name) {
    [$upload, $path] = flow($name);
    if ($name === 'project image' || $name === 'editor inline image') {
        expect(true)->toBeTrue(); // these flows add images rather than replace (covered by delete tests)

        return;
    }
    $upload(admin(), upload('valid.jpg'))->assertSuccessful();
    $old = $path();
    $upload(admin(), upload('valid.png'))->assertSuccessful();
    Storage::disk('public')->assertMissing($old);
    Storage::disk('public')->assertExists($path());
})->with('flows');

it('removes files when the record is deleted', function () {
    $admin = admin();
    [$upload] = flow('project image');
    $upload($admin, upload('valid.jpg'))->assertCreated();
    $image = ProjectImage::first();
    $this->actingAs($admin)->deleteJson("/api/v1/admin/projects/{$image->project_id}/images/{$image->id}")->assertOk();
    Storage::disk('public')->assertMissing([$image->path, $image->thumb_path]);

    foreach (['team photo' => fn () => '/api/v1/admin/team/'.TeamMember::value('id'), 'client logo' => fn () => '/api/v1/admin/clients/'.Client::value('id'), 'post cover' => fn () => '/api/v1/admin/posts/'.Post::value('id')] as $flowName => $uri) {
        [$up, $path] = flow($flowName);
        $up($admin, upload('valid.jpg'))->assertSuccessful();
        $stored = $path();
        $this->actingAs($admin)->deleteJson($uri())->assertOk();
        Storage::disk('public')->assertMissing($stored);
    }

    [$up, $path] = flow('site logo');
    $up($admin, upload('valid.png'))->assertSuccessful();
    $logo = $path();
    $this->actingAs($admin)->deleteJson('/api/v1/admin/settings/image/site_logo')->assertOk();
    Storage::disk('public')->assertMissing($logo);
});

it('lets editors upload content images but not branding images', function (string $name) {
    [$upload, , , $editorAllowed] = flow($name);
    $response = $upload(editor(), upload('valid.jpg'));
    $editorAllowed ? $response->assertSuccessful() : $response->assertForbidden();
})->with('flows');

it('accepts ICO only for the favicon', function () {
    flow('favicon')[0](admin(), upload('favicon.ico'))->assertSuccessful();
    expect(Setting::where('key', 'favicon')->value('value'))->toEndWith('.ico');
    flow('site logo')[0](admin(), upload('favicon.ico'))->assertStatus(422);
    flow('project image')[0](admin(), upload('favicon.ico'))->assertStatus(422);
});

it('enforces the 2 MB limit for branding images', function () {
    $big = UploadedFile::fake()->image('big.jpg', 3000, 3000)->size(3000);
    flow('og image')[0](admin(), $big)->assertStatus(422)->assertJsonPath('errors.image.0', fn ($m) => str_contains($m, '2 MB'));
});

it('returns JSON (not HTML) when the request exceeds post_max_size', function () {
    $response = $this->actingAs(admin())->call('POST', '/api/v1/admin/uploads/image', [], [], [], ['CONTENT_LENGTH' => 512 * 1024 * 1024, 'HTTP_ACCEPT' => 'application/json']);
    $response->assertStatus(413)->assertJsonStructure(['message', 'errors' => ['image']]);
});

it('uploads 12 large images sequentially even though their total exceeds post_max_size', function () {
    $dir = __DIR__.'/../fixtures/images';
    if (! file_exists("$dir/noise-1mb.jpg")) {
        $im = imagecreatetruecolor(1400, 1400);
        mt_srand(7);
        for ($y = 0; $y < 1400; $y++) {
            for ($x = 0; $x < 1400; $x++) {
                imagesetpixel($im, $x, $y, mt_rand(0, 0xFFFFFF));
            }
        }
        imagejpeg($im, "$dir/noise-1mb.jpg", 95);
    }
    $each = filesize("$dir/noise-1mb.jpg");
    $postMax = (int) ini_get('post_max_size') * 1024 * 1024;
    expect($each * 12)->toBeGreaterThan($postMax)->and($each)->toBeLessThan(5 * 1024 * 1024);

    $admin = admin();
    $project = Project::factory()->create();
    foreach (range(1, 12) as $i) {
        $this->actingAs($admin)->post("/api/v1/admin/projects/{$project->id}/images", ['image' => upload('noise-1mb.jpg')], ['Accept' => 'application/json'])->assertCreated();
    }
    expect($project->images()->count())->toBe(12);
    $this->actingAs($admin)->post("/api/v1/admin/projects/{$project->id}/images", ['image' => upload('valid.jpg')], ['Accept' => 'application/json'])->assertStatus(422);
});

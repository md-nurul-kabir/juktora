<?php

use App\Models\Post;
use App\Models\SitePage;
use App\Models\User;
use App\Support\SiteSettings;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public', ['url' => 'http://localhost/storage']));

it('edits a CMS page with localized sections', function () {
    asAdmin()->putJson('/api/v1/admin/pages/home', [
        'title' => t('Home', 'হোম'),
        'body' => t('<p>Hello</p><script>x</script>'),
        'sections' => [
            'en' => ['process_steps' => [['title' => 'Discover', 'text' => 'Learn', 'icon' => 'Search'], ['title' => '', 'text' => '']], 'industries' => [['title' => 'Schools', 'text' => 'Systems', 'service_slug' => 'school']]],
            'bn' => ['process_steps' => [], 'industries' => []],
        ],
    ])->assertOk()->assertJsonPath('data.sections.en.process_steps.0.title', 'Discover')->assertJsonCount(1, 'data.sections.en.process_steps');

    expect(SitePage::where('slug', 'home')->first()->getTranslation('body', 'en'))->not->toContain('script');
});

it('falls back per section to English publicly', function () {
    SitePage::factory()->create(['slug' => 'about', 'sections' => [
        'en' => ['values' => [['title' => 'Mission', 'text' => 'EN']], 'principles' => [['title' => 'Simple', 'text' => 'EN']]],
        'bn' => ['values' => [['title' => 'লক্ষ্য', 'text' => 'BN']], 'principles' => []],
    ]]);
    $bn = $this->getJson('/api/v1/pages/about?lang=bn')->assertOk()->json('data.sections');
    expect($bn['values'][0]['title'])->toBe('লক্ষ্য')->and($bn['principles'][0]['title'])->toBe('Simple');
});

it('validates section keys and icons and rejects unknown pages', function () {
    asAdmin()->putJson('/api/v1/admin/pages/about', ['title' => t('About'), 'sections' => ['en' => ['nonsense' => []]]])->assertStatus(422);
    asAdmin()->putJson('/api/v1/admin/pages/about', ['title' => t('About'), 'sections' => ['en' => ['values' => [['title' => 'x', 'icon' => 'Nope']]]]])->assertStatus(422);
    asAdmin()->getJson('/api/v1/admin/pages/products')->assertNotFound();
    $this->getJson('/api/v1/pages/products')->assertNotFound();
    asAdmin()->getJson('/api/v1/admin/pages')->assertOk()->assertJsonCount(count(config('site.pages')), 'data');
});

it('uploads, replaces and removes a page hero image', function () {
    asAdmin()->post('/api/v1/admin/pages/about/hero-image', ['image' => upload('valid.jpg')], ['Accept' => 'application/json'])->assertCreated();
    $old = SitePage::where('slug', 'about')->value('hero_image');
    asAdmin()->post('/api/v1/admin/pages/about/hero-image', ['image' => upload('valid.png')], ['Accept' => 'application/json'])->assertCreated();
    Storage::disk('public')->assertMissing($old);
    $new = SitePage::where('slug', 'about')->value('hero_image');
    asAdmin()->deleteJson('/api/v1/admin/pages/about/hero-image')->assertOk()->assertJsonPath('data.hero_image', null);
    Storage::disk('public')->assertMissing($new);
});

it('creates, publishes, unpublishes and deletes posts with cover images', function () {
    $user = admin();
    $id = $this->actingAs($user)->post('/api/v1/admin/posts', ['title' => t('Hello', 'হ্যালো'), 'body' => t('<p>Body</p>'), 'status' => 'draft', 'cover_image' => upload('valid.jpg')], ['Accept' => 'application/json'])->assertCreated()->json('data.id');
    $post = Post::find($id);
    expect($post->user_id)->toBe($user->id)->and($post->slug)->toBe('hello');
    $this->actingAs($user)->postJson("/api/v1/admin/posts/$id/publish")->assertOk()->assertJsonPath('data.status', 'published');
    $this->actingAs($user)->postJson("/api/v1/admin/posts/$id/unpublish")->assertOk()->assertJsonPath('data.status', 'draft');
    $cover = $post->fresh()->cover_image;
    $this->actingAs($user)->post("/api/v1/admin/posts/$id", ['_method' => 'PUT', 'cover_image' => upload('valid.png')], ['Accept' => 'application/json'])->assertOk();
    Storage::disk('public')->assertMissing($cover);
    $this->actingAs($user)->deleteJson("/api/v1/admin/posts/$id")->assertOk();
    expect(Post::count())->toBe(0);
});

it('lets editors create and publish posts but not delete them', function () {
    $post = Post::factory()->create();
    asEditor()->postJson('/api/v1/admin/posts', ['title' => t('E'), 'body' => t('<p>x</p>'), 'status' => 'published'])->assertCreated();
    asEditor()->postJson("/api/v1/admin/posts/{$post->id}/unpublish")->assertOk();
    asEditor()->deleteJson("/api/v1/admin/posts/{$post->id}")->assertForbidden();
});

it('exposes Insights publicly only when enabled', function () {
    $post = Post::factory()->create();
    Post::factory()->draft()->create();
    $this->getJson('/api/v1/posts')->assertNotFound();
    $this->getJson("/api/v1/posts/{$post->slug}")->assertNotFound();
    SiteSettings::put('show_insights', true);
    $this->getJson('/api/v1/posts')->assertOk()->assertJsonPath('data.meta.total', 1);
    $this->getJson("/api/v1/posts/{$post->slug}")->assertOk()->assertJsonPath('data.slug', $post->slug);
});

it('manages users and protects the last admin', function () {
    $me = admin();
    $id = $this->actingAs($me)->postJson('/api/v1/admin/users', ['name' => 'Ed', 'email' => 'ed@juktora.test', 'password' => 'Secret-pass-123', 'role' => 'editor'])->assertCreated()->json('data.id');
    $this->actingAs($me)->putJson("/api/v1/admin/users/$id", ['name' => 'Edd', 'role' => 'editor'])->assertOk()->assertJsonPath('data.name', 'Edd');
    $this->actingAs($me)->putJson("/api/v1/admin/users/{$me->id}", ['name' => 'Me', 'role' => 'editor'])->assertStatus(422);
    $this->actingAs($me)->deleteJson("/api/v1/admin/users/{$me->id}")->assertStatus(422);
    $this->actingAs($me)->deleteJson("/api/v1/admin/users/$id")->assertOk();
    expect(User::find($id))->toBeNull();
    asEditor()->getJson('/api/v1/admin/users')->assertForbidden();
});

<?php

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\ProjectImage;
use App\Models\Service;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public', ['url' => 'http://localhost/storage']));

function makeProject(array $attributes = []): array
{
    $service = Service::factory()->create();
    $category = ProjectCategory::factory()->create();

    return asAdmin()->postJson('/api/v1/admin/projects', [
        'title' => t('Inventory portal', 'ইনভেন্টরি পোর্টাল'),
        'summary' => t('A portal'),
        'description' => t('<p>Body</p>'),
        'project_category_id' => $category->id,
        'service_ids' => [$service->id],
        'tech_stack' => [' Laravel ', 'laravel', 'Vue', ''],
        'link_url' => 'https://example.com',
        'year' => 2026,
        'client_name' => 'Sample Client',
        'is_featured' => true,
        ...$attributes,
    ])->assertCreated()->json('data');
}

it('creates a project with category, services and normalised tech stack', function () {
    $data = makeProject();
    expect($data['slug'])->toBe('inventory-portal')
        ->and($data['tech_stack'])->toBe(['Laravel', 'Vue'])
        ->and($data['service_ids'])->toHaveCount(1)
        ->and($data['category'])->not->toBeNull();
});

it('accepts only http/https links', function (string $url, int $status) {
    asAdmin()->postJson('/api/v1/admin/projects', ['title' => t('P'), 'link_url' => $url])->assertStatus($status);
})->with([['javascript:alert(1)', 422], ['ftp://example.com', 422], ['data:text/html,hi', 422], ['https://juktora.com', 201], ['http://example.com/x', 201]]);

it('limits the tech stack to 12 entries', function () {
    asAdmin()->postJson('/api/v1/admin/projects', ['title' => t('P'), 'tech_stack' => array_map(fn ($i) => "t$i", range(1, 13))])->assertStatus(422)->assertJsonValidationErrors('tech_stack');
});

it('uploads one image per request, builds a thumbnail and uses the first image as cover', function () {
    $project = makeProject();
    $first = asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images", ['image' => upload('large-4000x3000.jpg'), 'alt' => t('Dashboard', 'ড্যাশবোর্ড')])->assertCreated();
    $image = ProjectImage::first();

    expect($first->json('data.cover_image_id'))->toBe($image->id)
        ->and($image->width)->toBe(2000)->and($image->height)->toBe(1500)
        ->and($first->json('data.image.url'))->toStartWith("http://localhost/storage/projects/{$project['id']}/");
    Storage::disk('public')->assertExists([$image->path, $image->thumb_path]);
    expect(getimagesize(Storage::disk('public')->path($image->thumb_path))[0])->toBe(800);

    asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images", ['image' => upload('valid.png')])->assertCreated()->assertJsonPath('data.cover_image_id', $image->id);
});

it('accepts 12 images sent sequentially and rejects the 13th', function () {
    $project = makeProject();
    foreach (range(1, 12) as $i) {
        asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images", ['image' => upload('valid.jpg')])->assertCreated();
    }
    asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images", ['image' => upload('valid.jpg')])->assertStatus(422)->assertJsonValidationErrors('image');
    expect(ProjectImage::count())->toBe(12);
});

it('sets the cover, reorders, edits alt/caption and deletes images', function () {
    $project = makeProject();
    $ids = collect(range(1, 3))->map(fn () => asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images", ['image' => upload('valid.jpg')])->json('data.image.id'))->all();

    asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images/{$ids[2]}/cover")->assertOk()->assertJsonPath('data.cover_image_id', $ids[2]);
    asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images/reorder", ['ids' => [$ids[2], $ids[0], $ids[1]]])->assertOk()
        ->assertJsonPath('data.images.0.id', $ids[2]);
    asAdmin()->putJson("/api/v1/admin/projects/{$project['id']}/images/{$ids[0]}", ['alt' => t('Alt', 'বিকল্প'), 'caption' => t('Cap')])->assertOk()
        ->assertJsonPath('data.alt', ['en' => 'Alt', 'bn' => 'বিকল্প']);

    $cover = ProjectImage::find($ids[2]);
    asAdmin()->deleteJson("/api/v1/admin/projects/{$project['id']}/images/{$ids[2]}")->assertOk()->assertJsonPath('data.cover_image_id', $ids[0]);
    Storage::disk('public')->assertMissing([$cover->path, $cover->thumb_path]);

    asAdmin()->deleteJson("/api/v1/admin/projects/{$project['id']}/images/{$ids[0]}")->assertOk();
    asAdmin()->deleteJson("/api/v1/admin/projects/{$project['id']}/images/{$ids[1]}")->assertOk()->assertJsonPath('data.cover_image_id', null);
});

it('refuses to touch an image of another project', function () {
    $a = makeProject();
    $b = Project::factory()->create();
    $imageId = asAdmin()->postJson("/api/v1/admin/projects/{$a['id']}/images", ['image' => upload('valid.jpg')])->json('data.image.id');
    asAdmin()->deleteJson("/api/v1/admin/projects/{$b->id}/images/$imageId")->assertNotFound();
    asAdmin()->postJson("/api/v1/admin/projects/{$b->id}/images/$imageId/cover")->assertNotFound();
});

it('deletes the project, its image rows and files', function () {
    $project = makeProject();
    asAdmin()->postJson("/api/v1/admin/projects/{$project['id']}/images", ['image' => upload('valid.jpg')]);
    $image = ProjectImage::first();
    asAdmin()->deleteJson("/api/v1/admin/projects/{$project['id']}")->assertOk();
    expect(Project::count())->toBe(0)->and(ProjectImage::count())->toBe(0);
    Storage::disk('public')->assertMissing([$image->path, $image->thumb_path]);
});

it('filters public projects by category, service and search and hides inactive ones', function () {
    $category = ProjectCategory::factory()->create(['slug' => 'erp']);
    $service = Service::factory()->create(['slug' => 'erp-systems']);
    $match = Project::factory()->create(['project_category_id' => $category->id, 'title' => t('ERP rollout')]);
    $match->services()->attach($service);
    Project::factory()->create(['title' => t('Other')]);
    Project::factory()->create(['is_active' => false, 'project_category_id' => $category->id]);

    expect($this->getJson('/api/v1/projects?category=erp')->json('data.meta.total'))->toBe(1)
        ->and($this->getJson('/api/v1/projects?service=erp-systems')->json('data.data.0.id'))->toBe($match->id)
        ->and($this->getJson('/api/v1/projects?search=rollout')->json('data.meta.total'))->toBe(1)
        ->and($this->getJson('/api/v1/projects')->json('data.meta.total'))->toBe(2);
});

it('paginates twelve projects per page', function () {
    Project::factory()->count(13)->create();
    $this->getJson('/api/v1/projects')->assertJsonCount(12, 'data.data')->assertJsonPath('data.meta.last_page', 2);
    $this->getJson('/api/v1/projects?page=2')->assertJsonCount(1, 'data.data');
});

it('returns project detail with gallery, services and previous/next', function () {
    $a = Project::factory()->create(['sort_order' => 1]);
    $b = Project::factory()->create(['sort_order' => 2]);
    $c = Project::factory()->create(['sort_order' => 3]);
    $this->getJson("/api/v1/projects/{$b->slug}")->assertOk()
        ->assertJsonPath('data.previous.slug', $a->slug)
        ->assertJsonPath('data.next.slug', $c->slug)
        ->assertJsonStructure(['data' => ['images', 'services', 'cover']]);
    $this->getJson("/api/v1/projects/{$a->slug}")->assertJsonPath('data.previous', null);
    Project::whereKey($c->id)->update(['is_active' => false]);
    $this->getJson("/api/v1/projects/{$c->slug}")->assertNotFound();
});

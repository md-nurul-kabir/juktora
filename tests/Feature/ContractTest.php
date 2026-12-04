<?php

use App\Models\Inquiry;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\SiteSettings;

beforeEach(function () {
    Service::factory()->count(2)->create();
    Project::factory()->count(2)->create();
    Inquiry::factory()->create();
});

it('wraps every paginated admin list in data.data + data.meta', function (string $uri) {
    asAdmin()->getJson("/api/v1/admin/$uri")
        ->assertOk()
        ->assertJsonStructure(['message', 'data' => ['data', 'meta' => ['current_page', 'last_page', 'per_page', 'total']]])
        ->assertJsonPath('message', fn ($m) => is_string($m) && $m !== '');
})->with(['services', 'project-categories', 'projects', 'team', 'pricing-plans', 'clients', 'faqs', 'stats', 'inquiries', 'posts', 'users']);

it('paginates the public project list', function () {
    $this->getJson('/api/v1/projects')->assertOk()->assertJsonStructure(['message', 'data' => ['data', 'meta' => ['current_page', 'last_page', 'per_page', 'total']]])
        ->assertJsonPath('data.meta.per_page', 12);
});

it('paginates the public posts list when Insights is enabled', function () {
    SiteSettings::put('show_insights', true);
    Post::factory()->create();
    $this->getJson('/api/v1/posts')->assertOk()->assertJsonStructure(['data' => ['data', 'meta' => ['total']]]);
});

it('returns 422 with errors keyed by field', function () {
    asAdmin()->postJson('/api/v1/admin/services', [])->assertStatus(422)->assertJsonStructure(['message', 'errors' => ['title']]);
});

it('returns a stable key set for public resources', function () {
    $service = $this->getJson('/api/v1/services')->json('data.0');
    expect(array_keys($service))->toEqual(['id', 'title', 'slug', 'short_description', 'description', 'icon', 'features', 'type', 'audience', 'own_offer', 'rent_offer', 'subdomain', 'is_featured']);

    $project = $this->getJson('/api/v1/projects')->json('data.data.0');
    expect(array_keys($project))->toEqual(['id', 'title', 'slug', 'category', 'client_name', 'summary', 'description', 'link_url', 'tech_stack', 'year', 'cover', 'images', 'services', 'is_featured']);
});

it('returns a stable key set for admin resources with both locales and bn_missing', function () {
    $service = asAdmin()->getJson('/api/v1/admin/services')->json('data.data.0');
    expect($service)->toHaveKeys(['id', 'title.en', 'title.bn', 'short_description', 'description', 'features', 'slug', 'icon', 'is_featured', 'is_active', 'sort_order', 'bn_missing', 'created_at']);
});

it('always returns roles and permissions for the authenticated user', function () {
    $user = editor();
    $this->actingAs($user)->getJson('/api/me')->assertOk()
        ->assertJsonStructure(['data' => ['id', 'name', 'email', 'roles', 'permissions']])
        ->assertJsonPath('data.roles', ['editor'])
        ->assertJsonPath('data.permissions', fn ($p) => in_array('projects.manage', $p, true) && ! in_array('settings.manage', $p, true));
});

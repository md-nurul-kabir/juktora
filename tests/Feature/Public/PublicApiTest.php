<?php

use App\Models\Client;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\TeamMember;
use App\Support\SiteSettings;
use Database\Seeders\SettingSeeder;
use Database\Seeders\SitePageSeeder;

it('returns the layout payload', function () {
    Service::factory()->count(8)->create();
    SiteSettings::put('linkedin_url', 'https://linkedin.com/company/juktora');
    config(['site.domain' => 'juktora.tech']);
    $this->getJson('/api/v1/layout')->assertOk()
        ->assertJsonPath('data.domain', 'juktora.tech')
        ->assertJsonStructure(['data' => ['locale', 'domain', 'locales', 'settings', 'theme', 'nav_services', 'footer' => ['services'], 'social', 'features' => ['insights', 'whatsapp_button'], 'whatsapp_url', 'phone_href']])
        ->assertJsonCount(8, 'data.nav_services')->assertJsonCount(6, 'data.footer.services')
        ->assertJsonPath('data.whatsapp_url', 'https://wa.me/8801933190565')
        ->assertJsonPath('data.phone_href', 'tel:+8801408512395')
        ->assertJsonPath('data.social.0.name', 'linkedin')
        ->assertJsonPath('data.features.insights', false);
});

it('returns empty arrays for the home payload on an empty database', function () {
    $data = $this->getJson('/api/v1/home')->assertOk()->json('data');
    expect(array_keys($data))->toEqual(['page', 'hero', 'featured_services', 'sectors', 'featured_projects', 'industries', 'process_steps', 'pricing_teaser', 'team_teaser', 'faqs', 'clients']);
    foreach (['featured_services', 'sectors', 'featured_projects', 'industries', 'process_steps', 'pricing_teaser', 'team_teaser', 'faqs', 'clients'] as $key) {
        expect($data[$key])->toBe([]);
    }
    expect($data['hero']['title'])->toBe('Built on Logic. Driven by Progress.')->and($data['hero']['highlight'])->toBe('Progress')->and($data['hero']['points'])->toHaveCount(4);
});

it('respects home limits and featured flags', function () {
    Service::factory()->count(3)->create(['is_featured' => true]);
    Service::factory()->create(['is_featured' => false]);
    Project::factory()->count(8)->featured()->create();
    PricingPlan::factory()->count(5)->create();
    TeamMember::factory()->count(6)->create();
    Faq::factory()->count(8)->create();
    Client::factory()->count(2)->create();
    $data = $this->getJson('/api/v1/home')->json('data');
    expect(count($data['featured_services']))->toBe(3)->and(count($data['featured_projects']))->toBe(6)
        ->and(count($data['pricing_teaser']))->toBe(3)->and(count($data['team_teaser']))->toBe(4)
        ->and(count($data['faqs']))->toBe(6)->and(count($data['clients']))->toBe(2);
});

it('applies the locale to the home payload', function () {
    $this->seed(SettingSeeder::class);
    $this->seed(SitePageSeeder::class);
    $data = $this->getJson('/api/v1/home?lang=bn')->json('data');
    expect($data['hero']['title'])->toBe('যুক্তিতে গড়া, অগ্রগতিতে চালিত।')->and($data['process_steps'][0]['title'])->toBe('ডিসকভার');
});

it('returns service detail with related projects and 404 for inactive services', function () {
    $service = Service::factory()->create();
    $projects = Project::factory()->count(4)->create();
    $projects->each(fn ($p) => $p->services()->attach($service));
    $this->getJson("/api/v1/services/{$service->slug}")->assertOk()->assertJsonCount(3, 'data.related_projects');
    $inactive = Service::factory()->inactive()->create();
    $this->getJson("/api/v1/services/{$inactive->slug}")->assertNotFound();
});

it('lists project categories with active project counts', function () {
    $category = ProjectCategory::factory()->create();
    Project::factory()->count(2)->create(['project_category_id' => $category->id]);
    Project::factory()->create(['project_category_id' => $category->id, 'is_active' => false]);
    $this->getJson('/api/v1/project-categories')->assertOk()->assertJsonPath('data.0.projects_count', 2);
});

it('returns an empty list of clients when none are active', function () {
    Client::factory()->create(['is_active' => false]);
    $this->getJson('/api/v1/clients')->assertOk()->assertJsonCount(0, 'data');
});

it('404s for removed legacy endpoints', function (string $uri) {
    $this->getJson($uri)->assertNotFound();
})->with(['/api/v1/products', '/api/v1/machines', '/api/v1/carousel-slides', '/api/v1/banners', '/api/v1/product-categories']);

it('404s for the legacy contact endpoint', function () {
    $this->postJson('/api/v1/contact', ['name' => 'x'])->assertStatus(404);
});

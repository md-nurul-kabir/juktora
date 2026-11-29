<?php

use App\Models\CarouselSlide;
use App\Models\HomeSection;
use App\Models\Post;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RolePermissionSeeder;

it('seeds essential categories and homepage configuration idempotently', function () {
    $this->seed(DatabaseSeeder::class);
    $this->seed(DatabaseSeeder::class);

    expect(ProductCategory::whereIn('slug', ['knitwear', 'sports', 'kids', 'denim', 'garments'])->count())->toBe(5)
        ->and(HomeSection::count())->toBe(5);
});

it('returns a stable home response when there is no home content', function () {
    $this->getJson('/api/v1/home')->assertOk()
        ->assertJsonStructure(['data' => ['sections', 'slides', 'hero_sidebar' => ['latest', 'popular', 'featured'], 'showcase_products', 'featured_items', 'about_widget', 'banners', 'latest_read_posts', 'latest_posts']]);
});

it('serves published posts and active menu categories publicly', function () {
    $this->seed(DatabaseSeeder::class);
    $category = ProductCategory::where('slug', 'knitwear')->firstOrFail();
    $post = Post::factory()->create(['status' => 'published', 'published_at' => now()->subMinute()]);

    $this->getJson('/api/v1/product-categories')->assertOk()->assertJsonFragment(['slug' => 'knitwear']);
    $this->getJson('/api/v1/posts/'.$post->slug)->assertOk()->assertJsonPath('data.slug', $post->slug)->assertJsonPath('data.body', $post->body);
});

it('allows editors to upload images but denies homepage content management', function () {
    $this->seed(RolePermissionSeeder::class);
    $editor = User::factory()->create();
    $editor->assignRole('editor');
    $this->actingAs($editor)->getJson('/api/v1/admin/home-sections')->assertForbidden();
    $this->actingAs($editor)->getJson('/api/v1/admin/meta')->assertOk()->assertJsonStructure(['data' => ['icons']]);
});

it('only includes active slides in home content', function () {
    CarouselSlide::factory()->create(['is_active' => true]);
    CarouselSlide::factory()->create(['is_active' => false]);
    $response = $this->getJson('/api/v1/home')->assertOk();

    expect($response->json('data.slides'))->toHaveCount(1);
});

it('shows the editable owner profile fields on the about page', function () {
    SitePage::factory()->create(['slug' => 'about']);
    foreach ([
        'md_name' => 'Sample Owner',
        'md_title' => 'Managing Director',
        'md_bio' => 'Leads product development and sourcing.',
    ] as $key => $value) {
        Setting::create(['key' => $key, 'value' => $value, 'group' => 'about_contact', 'is_public' => true]);
    }

    $this->getJson('/api/v1/pages/about')->assertOk()
        ->assertJsonPath('data.contact.md_name', 'Sample Owner')
        ->assertJsonPath('data.contact.md_title', 'Managing Director')
        ->assertJsonPath('data.contact.md_bio', 'Leads product development and sourcing.');
});

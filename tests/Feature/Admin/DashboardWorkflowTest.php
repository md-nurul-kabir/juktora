<?php

use App\Models\CarouselSlide;
use App\Models\Banner;
use App\Models\Client;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\SitePage;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

beforeEach(function () {
    $this->seed(RolePermissionSeeder::class);
    $admin = User::factory()->create();
    $admin->assignRole('admin');
    $this->actingAs($admin);
    Storage::fake('public');
});

it('creates and updates carousel slides with uploaded images', function () {
    $response = $this->post('/api/v1/admin/carousel-slides', [
        'title' => 'Knitwear collection',
        'image' => UploadedFile::fake()->image('slide.jpg'),
    ])->assertCreated();

    $slide = CarouselSlide::findOrFail($response->json('data.id'));
    Storage::disk('public')->assertExists($slide->image);
    $imageUrl = $response->json('data.image');
    expect($imageUrl)->toStartWith('/media/carousel-slides/');
    $fileResponse = $this->get($imageUrl);
    expect($fileResponse->status())->toBe(200, $fileResponse->content());
    $this->getJson('/api/v1/admin/carousel-slides')->assertOk()->assertJsonFragment(['image' => $imageUrl]);
    $this->getJson('/api/v1/home')->assertOk()->assertJsonFragment(['image' => $imageUrl]);

    $this->post('/api/v1/admin/carousel-slides/'.$slide->id, [
        '_method' => 'PUT',
        'title' => 'Updated knitwear collection',
        'image' => UploadedFile::fake()->image('updated.jpg'),
    ])->assertOk()->assertJsonPath('data.title', 'Updated knitwear collection');

    expect(CarouselSlide::findOrFail($slide->id)->image)->not->toBe($slide->image);
});

it('updates the about quality and clients pages with and without an image', function () {
    foreach (['about', 'quality', 'clients'] as $slug) {
        $page = SitePage::factory()->create(['slug' => $slug]);
        $payload = [
            '_method' => 'PUT',
            'title' => "Updated {$slug} page",
            'subtitle' => 'Updated page introduction',
            'body' => '<p>Updated company information.</p>',
            'sections' => json_encode($slug === 'about' ? ['highlights' => [], 'services' => [], 'values' => []] : ($slug === 'quality' ? ['process_steps' => [], 'commitments' => []] : [])),
            'meta_title' => "{$slug} page SEO",
            'meta_description' => 'Updated description',
        ];

        $this->post('/api/v1/admin/pages/'.$slug, $payload)
            ->assertOk()->assertJsonPath('data.title', "Updated {$slug} page");
        $this->post('/api/v1/admin/pages/'.$slug, $payload + [
            'hero_image' => UploadedFile::fake()->image("{$slug}.jpg"),
        ])->assertOk();

        expect(SitePage::findOrFail($page->id)->hero_image)->not->toBeNull();
    }
});

it('creates and updates product and client images', function () {
    $category = ProductCategory::factory()->create();
    $productResponse = $this->post('/api/v1/admin/products', [
        'name' => 'Cotton polo shirt',
        'product_category_id' => $category->id,
        'subcategory' => 'Polo shirts',
        'image' => UploadedFile::fake()->image('polo.jpg'),
    ])->assertCreated();
    $product = Product::findOrFail($productResponse->json('data.id'));
    Storage::disk('public')->assertExists($product->image);

    $this->post('/api/v1/admin/products/'.$product->id, [
        '_method' => 'PUT',
        'name' => 'Updated cotton polo shirt',
        'product_category_id' => $category->id,
        'subcategory' => 'Polo shirts',
        'image' => UploadedFile::fake()->image('new-polo.jpg'),
    ])->assertOk()->assertJsonPath('data.name', 'Updated cotton polo shirt');
    $product->refresh();
    $publicProduct = $this->getJson('/api/v1/products/'.$product->slug)->assertOk();
    $productUrl = $publicProduct->json('data.image');
    expect($productUrl)->toStartWith('/media/'.$product->image.'?signature=');
    $fileResponse = $this->get($productUrl);
    expect($fileResponse->status())->toBe(200, $fileResponse->content());
    $this->getJson('/api/v1/admin/products')->assertOk()->assertJsonFragment(['image' => $productUrl]);

    $clientResponse = $this->post('/api/v1/admin/clients', [
        'name' => 'Sample buyer',
        'logo' => UploadedFile::fake()->image('buyer.jpg'),
    ])->assertCreated();
    $client = Client::findOrFail($clientResponse->json('data.id'));
    Storage::disk('public')->assertExists($client->logo);

    $this->post('/api/v1/admin/clients/'.$client->id, [
        '_method' => 'PUT',
        'name' => 'Updated sample buyer',
        'logo' => UploadedFile::fake()->image('updated-buyer.jpg'),
    ])->assertOk()->assertJsonPath('data.name', 'Updated sample buyer');
});

it('creates and updates banner and post cover images', function () {
    $bannerResponse = $this->post('/api/v1/admin/banners', [
        'placement' => 'home_sidebar',
        'title' => 'Knitwear sourcing banner',
        'image' => UploadedFile::fake()->image('banner.jpg'),
    ])->assertCreated();
    $banner = Banner::findOrFail($bannerResponse->json('data.id'));
    Storage::disk('public')->assertExists($banner->image);

    $this->post('/api/v1/admin/banners/'.$banner->id, [
        '_method' => 'PUT',
        'placement' => 'posts_sidebar',
        'title' => 'Updated sourcing banner',
        'image' => UploadedFile::fake()->image('updated-banner.jpg'),
    ])->assertOk()->assertJsonPath('data.title', 'Updated sourcing banner');

    $postResponse = $this->post('/api/v1/admin/posts', [
        'title' => 'Knitwear production update',
        'body' => '<p>Production details.</p>',
        'status' => 'draft',
        'cover_image' => UploadedFile::fake()->image('post.jpg'),
    ])->assertCreated();
    $post = Post::findOrFail($postResponse->json('data.id'));
    Storage::disk('public')->assertExists($post->cover_image);

    $this->post('/api/v1/admin/posts/'.$post->id, [
        '_method' => 'PUT',
        'title' => 'Updated knitwear production update',
        'body' => '<p>Updated production details.</p>',
        'status' => 'draft',
        'cover_image' => UploadedFile::fake()->image('updated-post.jpg'),
    ])->assertOk()->assertJsonPath('data.title', 'Updated knitwear production update');
});

it('accepts product category and site branding image uploads', function () {
    $category = $this->post('/api/v1/admin/product-categories', [
        'name' => 'Knit tops',
        'icon' => 'Shirt',
        'is_active' => true,
        'show_in_menu' => true,
        'image' => UploadedFile::fake()->image('category.jpg'),
    ])->assertCreated();
    $categoryImage = $category->json('data.image');
    expect($categoryImage)->not->toBeNull();

    $setting = $this->post('/api/v1/admin/settings/image', [
        'key' => 'site_logo',
        'image' => UploadedFile::fake()->image('logo.png'),
    ])->assertOk()->assertJsonPath('data.key', 'site_logo');

    expect($setting->json('data.value'))->not->toBeNull();
});

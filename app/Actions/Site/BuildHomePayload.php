<?php

namespace App\Actions\Site;

use App\Http\Resources\CarouselSlideResource;
use App\Http\Resources\PostResource;
use App\Http\Resources\ProductResource;
use App\Models\Banner;
use App\Models\CarouselSlide;
use App\Models\HomeSection;
use App\Models\Post;
use App\Models\Product;
use App\Models\Setting;
use App\Services\MediaService;

class BuildHomePayload
{
    public function handle(): array
    {
        $definitions = collect(config('site.settings', []))->where('public', true)->keyBy('key');
        $stored = Setting::public()->pluck('value', 'key');
        $settings = $definitions->mapWithKeys(function ($definition, $key) use ($stored) {
            $value = $stored->has($key) ? $stored->get($key) : $definition['default'];
            return [$key => $definition['type'] === 'image' ? app(MediaService::class)->url($value) : $value];
        });
        $sections = HomeSection::query()->where('is_visible', true)->orderBy('sort_order')->get()->keyBy('key');
        $limit = fn ($key, $fallback) => max(1, min(24, (int) ($sections->get($key)?->item_limit ?? $fallback)));
        $productQuery = fn () => Product::with('category')->where('is_active', true)->whereHas('category', fn ($q) => $q->where('is_active', true));
        $asProducts = fn ($query) => ProductResource::collection($query->get())->resolve();
        $latestPosts = Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)]);
        $sectionPayload = $sections->map(fn ($section) => [
            'key' => $section->key, 'title' => $section->title, 'highlight' => $section->highlight,
            'subtitle' => $section->subtitle, 'item_limit' => $section->item_limit, 'config' => $section->config,
            'is_visible' => $section->is_visible, 'sort_order' => $section->sort_order,
        ])->all();
        $showcaseConfig = $sections->get('showcase')?->config ?? [];
        $featured = $productQuery();
        if (($showcaseConfig['source'] ?? 'featured') === 'featured') $featured->where('is_featured', true);
        $featured->orderBy('sort_order')->latest();
        if (! empty($showcaseConfig['category_slug'])) {
            $featured->whereHas('category', fn ($q) => $q->where('slug', $showcaseConfig['category_slug']));
        }

        $featuredConfig = $sections->get('featured')?->config ?? [];
        $featuredItems = collect();
        if (($featuredConfig['include_products'] ?? true) === true) {
            $products = ProductResource::collection($productQuery()->where('is_featured', true)->orderBy('sort_order')->latest()->get())->resolve();
            $featuredItems = $featuredItems->concat(collect($products)->map(fn ($item) => ['item_type' => 'product'] + $item));
        }
        if (($featuredConfig['include_posts'] ?? true) === true) {
            $posts = Post::published()->where('is_featured', true)
                ->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])
                ->latest('published_at')->get();
            $postItems = PostResource::collection($posts)->resolve();
            $featuredItems = $featuredItems->concat(collect($postItems)->map(fn ($item) => ['item_type' => 'post'] + $item));
        }
        $featuredItems = $featuredItems
            ->sortByDesc(fn ($item) => strtotime($item['published_at'] ?? $item['created_at'] ?? '') ?: 0)
            ->take($limit('featured', 8))
            ->values()
            ->all();

        return [
            'sections' => $sectionPayload,
            'slides' => CarouselSlideResource::collection(CarouselSlide::where('is_active', true)->orderBy('sort_order')->get())->resolve(),
            'hero_sidebar' => [
                'latest' => $asProducts($productQuery()->latest()->limit($limit('hero', 4))),
                'popular' => $asProducts($productQuery()->orderByDesc('view_count')->limit($limit('hero', 4))),
                'featured' => $asProducts($productQuery()->where('is_featured', true)->latest()->limit($limit('hero', 4))),
            ],
            'showcase_products' => $asProducts($featured->limit($limit('showcase', 6))),
            'featured_items' => $featuredItems,
            'about_widget' => [
                'title' => data_get($sections->get('latest_read')?->config, 'about_title', 'About'),
                'highlight' => data_get($sections->get('latest_read')?->config, 'about_highlight', 'Us'),
                'image' => $settings['about_profile_image'] ?? null,
                'name' => $settings['md_name'] ?? null, 'role' => $settings['md_title'] ?? null,
                'email' => $settings['md_email'] ?? null, 'phone' => $settings['md_phone'] ?? null,
                'bio' => $settings['md_bio'] ?? null,
            ],
            'banners' => Banner::where('is_active', true)->where('placement', 'home_sidebar')->orderBy('sort_order')->limit(3)->get()->map(fn ($banner) => (new \App\Http\Resources\BannerResource($banner))->resolve())->all(),
            'latest_read_posts' => PostResource::collection($latestPosts->latest('published_at')->limit($limit('latest_read', 5))->get())->resolve(),
            'latest_posts' => PostResource::collection(Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])->latest('published_at')->limit($limit('latest_posts', 12))->get())->resolve(),
        ];
    }
}

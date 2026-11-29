<?php

namespace App\Actions\Site;

use App\Http\Resources\PostResource;
use App\Http\Resources\ProductResource;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Setting;
use App\Services\MediaService;

class BuildLayoutPayload
{
    public function handle(): array
    {
        $stored = Setting::public()->pluck('value', 'key');
        $settings = [];
        foreach (collect(config('site.settings', []))->where('public', true) as $definition) {
            $key = $definition['key'];
            $value = $stored->has($key) ? $stored->get($key) : $definition['default'];
            $settings[$key] = match ($definition['type']) {
                'image' => app(MediaService::class)->url($value),
                'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                default => $value,
            };
        }
        $categories = ProductCategory::where('is_active', true)->orderBy('sort_order')->get();
        $selected = $categories->firstWhere('slug', $settings['footer_col2_category'] ?? 'garments') ?? $categories->first();
        $products = $selected ? Product::with('category')->where('product_category_id', $selected->id)->where('is_active', true)->latest()->limit(4)->get() : collect();

        return [
            'settings' => $settings,
            'themes' => config('site.themes', []),
            'nav_categories' => $categories->where('show_in_menu', true)->values()->map(fn ($category) => ['id' => $category->id, 'name' => $category->name, 'slug' => $category->slug, 'icon' => $category->icon])->all(),
            'footer' => [
                'col2' => ['title' => $settings['footer_col2_title'] ?? 'Garments & Clothing', 'category' => $selected ? ['name' => $selected->name, 'slug' => $selected->slug] : null, 'products' => ProductResource::collection($products)->resolve()],
                'col3' => ['title' => $settings['footer_col3_title'] ?? 'Trending', 'posts' => PostResource::collection(Post::published()->with(['author', 'clients', 'categories' => fn ($q) => $q->where('is_active', true)])->orderByDesc('view_count')->limit(5)->get())->resolve()],
            ],
            'social' => collect(['facebook', 'instagram', 'linkedin', 'youtube', 'x'])->filter(fn ($network) => ! empty($settings[$network.'_url']))->map(fn ($network) => ['name' => $network, 'url' => $settings[$network.'_url']])->values()->all(),
        ];
    }
}

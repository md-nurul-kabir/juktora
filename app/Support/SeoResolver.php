<?php

namespace App\Support;

use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Models\SitePage;
use App\Services\MediaService;
use Illuminate\Support\Str;

/** Resolves localized <head> meta for a public path (shared by SpaController and tests). */
class SeoResolver
{
    public const STATIC_PAGES = ['services' => 'services', 'work' => 'work', 'pricing' => 'pricing', 'team' => 'team', 'about' => 'about', 'contact' => 'contact', 'faq' => null, 'insights' => null];

    public function __construct(private readonly MediaService $media) {}

    /** @param string $path path without locale prefix and without leading slash */
    public function resolve(string $path, string $locale): array
    {
        $siteName = (string) SiteSettings::get('site_name');
        $defaultTitle = (string) SiteSettings::get('seo_default_title', $locale);
        $defaultDescription = (string) SiteSettings::get('seo_default_description', $locale);
        $path = trim($path, '/');
        $segments = $path === '' ? [] : explode('/', $path);

        $meta = [
            'title' => $defaultTitle ?: $siteName,
            'description' => $defaultDescription,
            'image' => $this->media->url(SiteSettings::get('og_image')),
            'type' => 'website',
            'robots' => 'index,follow',
            'json_ld' => null,
            'indexable' => true,
        ];

        if (in_array($segments[0] ?? '', ['admin', 'login'], true)) {
            return [...$meta, 'title' => 'Admin · '.$siteName, 'robots' => 'noindex,nofollow', 'indexable' => false];
        }

        $titled = fn (?string $title) => $title ? $title.' · '.$siteName : $meta['title'];

        if ($segments === []) {
            $meta['json_ld'] = $this->organization($locale);
        } elseif (count($segments) === 1 && array_key_exists($segments[0], self::STATIC_PAGES)) {
            $page = self::STATIC_PAGES[$segments[0]] ? SitePage::where('slug', self::STATIC_PAGES[$segments[0]])->first() : null;
            $title = ($page ? ($page->getTranslation('meta_title', $locale) ?: $page->getTranslation('title', $locale)) : null)
                ?: __('site.pages.'.$segments[0], [], $locale);
            $meta['title'] = $titled($title);
            $description = $page ? ($page->getTranslation('meta_description', $locale) ?: $page->getTranslation('subtitle', $locale)) : null;
            $meta['description'] = $description ?: $meta['description'];
        } elseif (count($segments) === 2 && $segments[0] === 'services' && ($service = Service::active()->where('slug', $segments[1])->first())) {
            $meta['title'] = $titled($service->getTranslation('title', $locale));
            $meta['description'] = $service->getTranslation('short_description', $locale) ?: $meta['description'];
        } elseif (count($segments) === 2 && $segments[0] === 'work' && ($project = Project::active()->with(['cover', 'images'])->where('slug', $segments[1])->first())) {
            $meta['title'] = $titled($project->getTranslation('title', $locale));
            $meta['description'] = $project->getTranslation('summary', $locale) ?: $meta['description'];
            $cover = $project->cover ?? $project->images->first();
            $meta['image'] = $cover ? $this->media->url($cover->path) : $meta['image'];
            $meta['type'] = 'article';
        } elseif (count($segments) === 2 && $segments[0] === 'insights' && SiteSettings::get('show_insights') && ($post = Post::published()->where('slug', $segments[1])->first())) {
            $meta['title'] = $titled($post->getTranslation('meta_title', $locale) ?: $post->getTranslation('title', $locale));
            $meta['description'] = $post->getTranslation('meta_description', $locale) ?: $post->getTranslation('excerpt', $locale) ?: $meta['description'];
            $meta['image'] = $post->cover_image ? $this->media->url($post->cover_image) : $meta['image'];
            $meta['type'] = 'article';
        }

        $meta['description'] = Str::limit(trim(strip_tags((string) $meta['description'])), 300, '…');

        return $meta;
    }

    public static function url(string $path, string $locale): string
    {
        $base = rtrim(config('app.url'), '/');
        $path = trim($path, '/');
        $prefix = $locale === config('site.default_locale', 'en') ? '' : '/'.$locale;
        $full = $prefix.($path === '' ? '' : '/'.$path);

        return $base.($full === '' ? '/' : $full);
    }

    private function organization(string $locale): array
    {
        $sameAs = array_values(array_filter(array_map(fn ($k) => SiteSettings::get($k), ['linkedin_url', 'github_url', 'facebook_url', 'x_url', 'youtube_url'])));

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => SiteSettings::get('site_name'),
            'url' => rtrim(config('app.url'), '/'),
            'logo' => $this->media->url(SiteSettings::get('site_logo')),
            'description' => SiteSettings::get('seo_default_description', $locale),
            'email' => SiteSettings::get('email'),
            'telephone' => SiteSettings::get('phone'),
            'address' => SiteSettings::get('address', 'en') ? ['@type' => 'PostalAddress', 'streetAddress' => SiteSettings::get('address', 'en'), 'addressCountry' => 'BD'] : null,
            'sameAs' => $sameAs ?: null,
        ]);
    }
}

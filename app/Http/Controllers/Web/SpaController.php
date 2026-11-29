<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\MediaService;
use App\Support\SeoResolver;
use App\Support\SiteSettings;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Serves the Vue SPA shell with server-side, localized SEO tags and the inlined theme. */
class SpaController extends Controller
{
    public function __invoke(Request $request, SeoResolver $seo, MediaService $media): Response
    {
        $segments = $request->segments();
        $locale = config('site.default_locale', 'en');
        if (($segments[0] ?? null) === 'bn') {
            $locale = 'bn';
            array_shift($segments);
        }
        app()->setLocale($locale);
        $path = implode('/', $segments);
        $meta = $seo->resolve($path, $locale);
        $theme = SiteSettings::theme();

        $alternates = $meta['indexable'] ? [
            'en' => SeoResolver::url($path, 'en'),
            'bn' => SeoResolver::url($path, 'bn'),
            'x-default' => SeoResolver::url($path, 'en'),
        ] : [];

        return response()->view('app', [
            'lang' => $locale,
            'meta' => $meta,
            'canonical' => SeoResolver::url($path, $locale),
            'alternates' => $alternates,
            'ogLocale' => $locale === 'bn' ? 'bn_BD' : 'en_US',
            'siteName' => SiteSettings::get('site_name'),
            'themeCss' => $theme['css'],
            'themeColor' => $theme['primary'],
            'favicon' => $media->url(SiteSettings::get('favicon')),
        ])->header('Content-Language', $locale);
    }
}

<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Project;
use App\Models\Service;
use App\Support\SeoResolver;
use App\Support\SiteSettings;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function sitemap(): Response
    {
        $entries = collect(['', 'services', 'work', 'pricing', 'team', 'about', 'contact', 'faq'])->map(fn ($p) => ['path' => $p, 'lastmod' => null]);
        if (SiteSettings::get('show_insights')) {
            $entries->push(['path' => 'insights', 'lastmod' => null]);
            Post::published()->get(['slug', 'updated_at'])->each(fn ($p) => $entries->push(['path' => 'insights/'.$p->slug, 'lastmod' => $p->updated_at]));
        }
        Service::active()->ordered()->get(['slug', 'updated_at'])->each(fn ($s) => $entries->push(['path' => 'services/'.$s->slug, 'lastmod' => $s->updated_at]));
        Project::active()->ordered()->get(['slug', 'updated_at'])->each(fn ($p) => $entries->push(['path' => 'work/'.$p->slug, 'lastmod' => $p->updated_at]));

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">'."\n";
        foreach ($entries as $entry) {
            foreach (['en', 'bn'] as $locale) {
                $xml .= '  <url>'."\n".'    <loc>'.e(SeoResolver::url($entry['path'], $locale)).'</loc>'."\n";
                if ($entry['lastmod']) {
                    $xml .= '    <lastmod>'.$entry['lastmod']->toDateString().'</lastmod>'."\n";
                }
                foreach (['en' => 'en', 'bn' => 'bn', 'x-default' => 'en'] as $hreflang => $target) {
                    $xml .= '    <xhtml:link rel="alternate" hreflang="'.$hreflang.'" href="'.e(SeoResolver::url($entry['path'], $target)).'"/>'."\n";
                }
                $xml .= '  </url>'."\n";
            }
        }
        $xml .= '</urlset>'."\n";

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }

    public function robots(): Response
    {
        $body = "User-agent: *\nDisallow: /admin\nDisallow: /login\nDisallow: /api/\n\nSitemap: ".rtrim(config('app.url'), '/')."/sitemap.xml\n";

        return response($body, 200, ['Content-Type' => 'text/plain; charset=UTF-8']);
    }
}

<?php

namespace App\Actions\Site;

use App\Models\Service;
use App\Support\ContactLinks;
use App\Support\SiteSettings;

class BuildLayoutPayload
{
    public function handle(): array
    {
        $locale = app()->getLocale();
        $settings = SiteSettings::publicValues($locale);
        $services = Service::query()->active()->ordered()->get(['id', 'title', 'slug', 'short_description', 'icon']);
        $nav = $services->map(fn (Service $s) => [
            'id' => $s->id,
            'title' => $s->getTranslation('title', $locale),
            'slug' => $s->slug,
            'short_description' => $s->getTranslation('short_description', $locale) ?: null,
            'icon' => $s->icon,
        ])->values();

        $theme = SiteSettings::theme();
        unset($theme['css']);

        return [
            'locale' => $locale,
            'domain' => config('site.domain'),
            'locales' => collect(config('site.locales'))->map(fn ($name, $code) => ['code' => $code, 'name' => $name])->values()->all(),
            'settings' => $settings,
            'theme' => $theme,
            'nav_services' => $nav->all(),
            'footer' => ['services' => $nav->take(6)->values()->all()],
            'social' => collect(['linkedin', 'github', 'facebook', 'x', 'youtube'])
                ->filter(fn ($n) => ! empty($settings[$n.'_url']))
                ->map(fn ($n) => ['name' => $n, 'url' => $settings[$n.'_url']])->values()->all(),
            'features' => [
                'insights' => (bool) $settings['show_insights'],
                'whatsapp_button' => (bool) $settings['show_whatsapp_button'],
            ],
            'whatsapp_url' => ContactLinks::whatsapp($settings['whatsapp'] ?? null),
            'phone_href' => ContactLinks::phoneHref($settings['phone'] ?? null),
        ];
    }
}

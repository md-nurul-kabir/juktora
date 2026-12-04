<?php

use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\TeamMember;
use App\Models\User;
use App\Support\SiteSettings;

beforeEach(fn () => $this->seed());

it('is idempotent', function () {
    $counts = fn () => [Service::count(), ProjectCategory::count(), PricingPlan::count(), Faq::count(), SitePage::count(), Setting::count(), Project::count(), TeamMember::count(), User::count()];
    $before = $counts();
    $this->seed();
    expect($counts())->toBe($before)->and($before)->toBe([16, 8, 6, 6, 7, count(SiteSettings::definitions()) - count(SiteSettings::imageKeys()), 3, 4, 2]);
});

it('seeds the brand and contact data exactly', function () {
    expect(SiteSettings::get('site_name'))->toBe('Juktora Technologies')
        ->and(SiteSettings::get('site_tagline', 'en'))->toBe('Built on Logic. Driven by Progress')
        ->and(SiteSettings::get('seo_default_description', 'en'))->toStartWith('Juktora Technologies is a software development and technology solutions company')
        ->and(SiteSettings::get('email'))->toBe('rana.nurul.kabir66@gmail.com')
        ->and(SiteSettings::get('phone'))->toBe('+880 1408512395')
        ->and(SiteSettings::get('whatsapp'))->toBe('01933190565')
        ->and(SiteSettings::get('notification_email'))->toBe('rana.nurul.kabir66@gmail.com')
        ->and(SiteSettings::get('address', 'en'))->toBe('Monoara Housing, Pallabi, Dhaka, Bangladesh')
        ->and(SiteSettings::get('site_logo'))->toBeNull()
        ->and(SiteSettings::get('theme_preset'))->toBe('teal');
});

it('features exactly the first six services', function () {
    expect(Service::where('is_featured', true)->orderBy('sort_order')->pluck('slug')->all())->toBe(['web-application-development', 'mobile-app-development', 'custom-business-software', 'erp-systems', 'saas-platform-development', 'ai-solutions-automation']);
});

it('seeds only custom-quote pricing with one highlighted plan', function () {
    expect(PricingPlan::where('is_highlighted', true)->pluck('slug')->all())->toBe(['e-commerce-store']);
    PricingPlan::all()->each(fn ($p) => expect($p->getTranslation('price_label', 'en'))->toBe('Custom quote'));
});

it('has non-empty Bengali for every translatable field of major seeded content', function () {
    foreach ([Service::all(), PricingPlan::all(), Faq::all(), ProjectCategory::all()] as $collection) {
        foreach ($collection as $model) {
            expect($model->bnMissing())->toBe([], class_basename($model)." {$model->id} is missing Bengali");
        }
    }
    foreach (SitePage::all() as $page) {
        expect($page->bnMissing())->toBe([], "page {$page->slug}");
        $sections = $page->getTranslations('sections');
        foreach ($sections['en'] ?? [] as $key => $rows) {
            expect(count($sections['bn'][$key] ?? []))->toBe(count($rows), "page {$page->slug} section $key");
        }
    }
    foreach (SiteSettings::translatableKeys() as $key) {
        $values = SiteSettings::translations($key);
        if (in_array($key, ['business_hours'], true)) {
            continue; // intentionally empty until the owner sets hours
        }
        expect($values['bn'])->not->toBeNull("setting $key bn")->and($values['en'])->not->toBeNull("setting $key en");
    }
});

it('labels demo content as samples', function () {
    Project::all()->each(fn ($p) => expect($p->getTranslation('title', 'en'))->toStartWith('Sample project'));
    TeamMember::all()->each(fn ($m) => expect($m->getTranslation('name', 'en'))->toStartWith('Sample Member'));
});

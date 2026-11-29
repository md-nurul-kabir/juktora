<?php

use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Service;
use App\Support\SiteSettings;

it('lists static pages, services and projects in both locales with alternates', function () {
    $service = Service::factory()->create(['slug' => 'erp-systems']);
    $project = Project::factory()->create(['slug' => 'acme-erp']);
    Project::factory()->create(['slug' => 'hidden', 'is_active' => false]);

    $xml = $this->get('/sitemap.xml')->assertOk()->assertHeader('Content-Type', 'application/xml; charset=UTF-8')->getContent();
    expect($xml)->toContain('<loc>http://localhost/</loc>')->toContain('<loc>http://localhost/bn</loc>')
        ->toContain('<loc>http://localhost/services/erp-systems</loc>')->toContain('<loc>http://localhost/bn/work/acme-erp</loc>')
        ->toContain('hreflang="x-default" href="http://localhost/work/acme-erp"')->toContain('xmlns:xhtml')
        ->not->toContain('hidden')->not->toContain('/insights');
    SiteSettings::put('show_insights', true);
    expect($this->get('/sitemap.xml')->getContent())->toContain('<loc>http://localhost/insights</loc>');
});

it('serves robots.txt', function () {
    $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: http://localhost/sitemap.xml');
});

it('renders localized meta for a project page', function () {
    $project = Project::factory()->create(['slug' => 'acme-erp', 'title' => t('Acme ERP', 'অ্যাকমি ইআরপি'), 'summary' => t('ERP for Acme', 'অ্যাকমির জন্য ইআরপি')]);
    $image = ProjectImage::create(['project_id' => $project->id, 'path' => 'projects/1/cover.jpg', 'thumb_path' => null]);
    $project->update(['cover_image_id' => $image->id]);

    $this->get('/work/acme-erp')->assertOk()
        ->assertSee('<title>Acme ERP · Juktora Technologies</title>', false)
        ->assertSee('<meta property="og:image" content="http://localhost/storage/projects/1/cover.jpg">', false)
        ->assertSee('<meta property="og:locale" content="en_US">', false)
        ->assertSee('<link rel="canonical" href="http://localhost/work/acme-erp">', false)
        ->assertSee('hreflang="bn" href="http://localhost/bn/work/acme-erp"', false)
        ->assertSee('hreflang="x-default"', false);

    $this->get('/bn/work/acme-erp')->assertOk()
        ->assertSee('<title>অ্যাকমি ইআরপি · Juktora Technologies</title>', false)
        ->assertSee('content="অ্যাকমির জন্য ইআরপি"', false)
        ->assertSee('<meta property="og:locale" content="bn_BD">', false)
        ->assertSee('<link rel="canonical" href="http://localhost/bn/work/acme-erp">', false);
});

it('falls back to English meta when Bengali is missing', function () {
    Project::factory()->create(['slug' => 'only-en', 'title' => t('Only English', null)]);
    $this->get('/bn/work/only-en')->assertSee('<title>Only English · Juktora Technologies</title>', false);
});

it('uses generic meta for unknown slugs', function () {
    $this->get('/work/does-not-exist')->assertOk()->assertSee('<title>Juktora Technologies — Built on Logic. Driven by Progress</title>', false);
});

it('renders service meta and organization JSON-LD on the home page', function () {
    Service::factory()->create(['slug' => 'erp', 'title' => t('ERP Systems'), 'short_description' => t('Connected ERP')]);
    $this->get('/services/erp')->assertSee('<title>ERP Systems · Juktora Technologies</title>', false)->assertSee('content="Connected ERP"', false);
    $this->get('/')->assertSee('application/ld+json', false)->assertSee('"@type":"Organization"', false)->assertSee('"name":"Juktora Technologies"', false);
});

it('marks admin pages noindex', function () {
    $this->get('/admin')->assertSee('<meta name="robots" content="noindex,nofollow">', false)->assertDontSee('rel="canonical"', false);
    $this->get('/login')->assertSee('noindex', false);
});

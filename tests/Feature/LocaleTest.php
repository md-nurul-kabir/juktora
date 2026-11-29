<?php

use App\Models\Faq;
use App\Models\Project;
use App\Models\Service;
use App\Services\UniqueSlug;

it('resolves the API locale with lang > X-Locale > default and falls back for invalid values', function () {
    $this->getJson('/api/v1/layout')->assertJsonPath('data.locale', 'en')->assertHeader('Content-Language', 'en');
    $this->getJson('/api/v1/layout', ['X-Locale' => 'bn'])->assertJsonPath('data.locale', 'bn')->assertHeader('Content-Language', 'bn');
    $this->getJson('/api/v1/layout?lang=en', ['X-Locale' => 'bn'])->assertJsonPath('data.locale', 'en');
    $this->getJson('/api/v1/layout?lang=fr')->assertJsonPath('data.locale', 'en');
    $this->getJson('/api/v1/layout', ['X-Locale' => 'xx'])->assertJsonPath('data.locale', 'en');
});

it('uses the URL prefix for the SPA shell', function () {
    $this->get('/bn/about')->assertOk()->assertSee('<html lang="bn">', false)->assertHeader('Content-Language', 'bn');
    $this->get('/about')->assertSee('<html lang="en">', false);
});

it('sends Vary: X-Locale on API responses', function () {
    expect($this->getJson('/api/v1/services')->headers->get('Vary'))->toContain('X-Locale');
});

it('localizes public resources and falls back to English when Bengali is missing or empty', function () {
    Service::factory()->create(['title' => t('Web', 'ওয়েব'), 'short_description' => t('Short', '')]);
    $bn = $this->getJson('/api/v1/services?lang=bn')->json('data.0');
    expect($bn['title'])->toBe('ওয়েব')->and($bn['short_description'])->toBe('Short');
    expect($this->getJson('/api/v1/services')->json('data.0.title'))->toBe('Web');
});

it('falls back to English list values when the Bengali list is empty', function () {
    Service::factory()->create(['features' => ['en' => ['Fast', 'Secure'], 'bn' => []]]);
    expect($this->getJson('/api/v1/services?lang=bn')->json('data.0.features'))->toBe(['Fast', 'Secure']);
});

it('returns both locales and bn_missing in admin resources', function () {
    Service::factory()->create(['title' => t('Web', null), 'short_description' => t('Short', 'সংক্ষিপ্ত')]);
    $row = asAdmin()->getJson('/api/v1/admin/services')->json('data.data.0');
    expect($row['title'])->toBe(['en' => 'Web', 'bn' => null])->and($row['bn_missing'])->toContain('title')->not->toContain('short_description');
});

it('requires English on primary fields, accepts optional Bengali and enforces per-locale max length', function () {
    asAdmin()->postJson('/api/v1/admin/services', ['title' => t(null, 'শুধু বাংলা')])->assertStatus(422)->assertJsonValidationErrors('title.en');
    asAdmin()->postJson('/api/v1/admin/services', ['title' => t('Valid', str_repeat('ক', 151))])->assertStatus(422)->assertJsonValidationErrors('title.bn');
    asAdmin()->postJson('/api/v1/admin/services', ['title' => t('Valid')])->assertCreated();
});

it('generates slugs once from English and keeps them stable across renames and locales', function () {
    $id = asAdmin()->postJson('/api/v1/admin/services', ['title' => t('Cloud Hosting', 'ক্লাউড হোস্টিং')])->json('data.id');
    expect(Service::find($id)->slug)->toBe('cloud-hosting');
    asAdmin()->putJson("/api/v1/admin/services/$id", ['title' => t('Renamed', 'নতুন নাম')])->assertOk()->assertJsonPath('data.slug', 'cloud-hosting');
    asAdmin()->putJson("/api/v1/admin/services/$id", ['slug' => 'custom-slug'])->assertOk()->assertJsonPath('data.slug', 'custom-slug');
});

it('creates a non-empty unique slug for Bengali-only text', function () {
    $category = asAdmin()->postJson('/api/v1/admin/project-categories', ['name' => t('x')])->json('data');
    $a = app(UniqueSlug::class)->make('যুক্তি', Service::class);
    expect($a)->not->toBe('')->and($category['slug'])->toBe('x');
});

it('searches English and Bengali text', function () {
    Project::factory()->create(['title' => t('Inventory portal', 'ইনভেন্টরি পোর্টাল')]);
    Project::factory()->create(['title' => t('School app', 'স্কুল অ্যাপ')]);
    expect($this->getJson('/api/v1/projects?search=portal')->json('data.meta.total'))->toBe(1)
        ->and($this->getJson('/api/v1/projects?search='.urlencode('স্কুল'))->json('data.meta.total'))->toBe(1);
    expect(asAdmin()->getJson('/api/v1/admin/projects?search='.urlencode('ইনভেন্টরি'))->json('data.meta.total'))->toBe(1);
});

it('filters admin lists by missing Bengali', function () {
    Faq::factory()->create(['question' => t('Q1', 'প্রশ্ন ১'), 'answer' => t('A1', 'উত্তর')]);
    Faq::factory()->create(['question' => t('Q2', null), 'answer' => t('A2', 'উত্তর')]);
    Faq::factory()->create(['question' => t('Q3', 'প্রশ্ন'), 'answer' => t('A3', '')]);
    expect(asAdmin()->getJson('/api/v1/admin/faqs?missing_bn=1')->json('data.meta.total'))->toBe(2);
});

it('localizes budget and timeline labels', function () {
    expect(__('inquiry.budgets.under_50k', [], 'bn'))->toBe('৳50,000-এর কম')
        ->and(__('inquiry.timelines.asap', [], 'en'))->toBe('As soon as possible');
});

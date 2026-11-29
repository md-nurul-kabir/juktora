<?php

use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Stat;

/** [uri, model, valid payload, invalid payload, invalid field, public uri|null] */
dataset('modules', [
    'services' => ['services', Service::class, ['title' => t('Web apps', 'ওয়েব অ্যাপ'), 'short_description' => t('Short'), 'icon' => 'Globe', 'features' => ['en' => [' Fast ', 'fast', 'Secure', ''], 'bn' => ['দ্রুত']], 'description' => t('<p>Hi</p><script>alert(1)</script>')], ['title' => t(''), 'icon' => 'NotAnIcon'], 'title.en', '/api/v1/services'],
    'project categories' => ['project-categories', ProjectCategory::class, ['name' => t('Web Apps', 'ওয়েব অ্যাপ')], ['name' => t(str_repeat('a', 101))], 'name.en', '/api/v1/project-categories'],
    'pricing plans' => ['pricing-plans', PricingPlan::class, ['name' => t('Starter', 'স্টার্টার'), 'group_key' => 'websites', 'features' => ['en' => ['One', 'Two'], 'bn' => []], 'is_highlighted' => true], ['name' => t(''), 'group_key' => 'has spaces'], 'name.en', '/api/v1/pricing-plans'],
    'faqs' => ['faqs', Faq::class, ['question' => t('Why?', 'কেন?'), 'answer' => t('Because.', 'কারণ।')], ['question' => t('Why?')], 'answer', '/api/v1/faqs'],
    'stats' => ['stats', Stat::class, ['label' => t('Projects', 'প্রজেক্ট'), 'value' => '12'], ['label' => t('x')], 'value', '/api/v1/stats'],
]);

it('creates, shows, updates and deletes records', function (string $uri, string $model, array $valid) {
    $id = asAdmin()->postJson("/api/v1/admin/$uri", $valid)->assertCreated()->assertJsonPath('message', fn ($m) => $m !== '')->json('data.id');
    expect($model::find($id))->not->toBeNull();
    asAdmin()->getJson("/api/v1/admin/$uri/$id")->assertOk()->assertJsonPath('data.id', $id);
    asAdmin()->putJson("/api/v1/admin/$uri/$id", ['is_active' => false])->assertOk()->assertJsonPath('data.is_active', false);
    asAdmin()->deleteJson("/api/v1/admin/$uri/$id")->assertOk();
    expect($model::find($id))->toBeNull();
})->with('modules');

it('validates input', function (string $uri, string $model, array $valid, array $invalid, string $field) {
    asAdmin()->postJson("/api/v1/admin/$uri", $invalid)->assertStatus(422)->assertJsonValidationErrors($field);
})->with('modules');

it('lets editors manage content', function (string $uri, string $model, array $valid) {
    asEditor()->postJson("/api/v1/admin/$uri", $valid)->assertCreated();
})->with('modules');

it('rejects guests', function (string $uri, string $model, array $valid) {
    $this->getJson("/api/v1/admin/$uri")->assertUnauthorized();
    $this->postJson("/api/v1/admin/$uri", $valid)->assertUnauthorized();
})->with('modules');

it('persists reorder', function (string $uri, string $model) {
    $a = $model::factory()->create();
    $b = $model::factory()->create();
    $c = $model::factory()->create();
    asAdmin()->postJson("/api/v1/admin/$uri/reorder", ['ids' => [$c->id, $a->id, $b->id]])->assertOk();
    expect($model::query()->ordered()->pluck('id')->all())->toBe([$c->id, $a->id, $b->id]);
})->with('modules');

it('hides inactive records publicly', function (string $uri, string $model, array $valid, array $invalid, string $field, string $public) {
    $model::factory()->create(['is_active' => false]);
    $active = $model::factory()->create();
    $ids = collect($this->getJson($public)->assertOk()->json('data'))->pluck('id');
    expect($ids->all())->toBe([$active->id]);
})->with('modules');

it('trims, de-duplicates and sanitises service input', function () {
    $data = asAdmin()->postJson('/api/v1/admin/services', ['title' => t('Svc'), 'features' => ['en' => [' Fast ', 'fast', 'Secure', ''], 'bn' => ['দ্রুত']], 'description' => t('<p onclick="x()">Hi</p><script>alert(1)</script><a href="javascript:alert(1)">x</a>')])->json('data');
    expect($data['features']['en'])->toBe(['Fast', 'Secure'])
        ->and($data['description']['en'])->not->toContain('script')->not->toContain('onclick')->not->toContain('javascript:');
});

it('limits feature lists per locale', function () {
    asAdmin()->postJson('/api/v1/admin/services', ['title' => t('Svc'), 'features' => ['en' => array_fill(0, 9, 'x')]])->assertStatus(422)->assertJsonValidationErrors('features.en');
    asAdmin()->postJson('/api/v1/admin/services', ['title' => t('Svc'), 'features' => ['bn' => [str_repeat('ক', 101)]]])->assertStatus(422)->assertJsonValidationErrors('features.bn.0');
});

it('nulls the category of projects when a category is deleted', function () {
    $category = ProjectCategory::factory()->create();
    $project = Project::factory()->create(['project_category_id' => $category->id]);
    asAdmin()->deleteJson("/api/v1/admin/project-categories/{$category->id}")->assertOk();
    expect($project->fresh()->project_category_id)->toBeNull();
});

it('groups pricing plans by group_key', function () {
    PricingPlan::factory()->create(['group_key' => 'websites']);
    PricingPlan::factory()->create(['group_key' => 'software']);
    expect(collect($this->getJson('/api/v1/pricing-plans')->json('data'))->pluck('group_key')->unique()->values()->all())->toEqualCanonicalizing(['websites', 'software']);
});

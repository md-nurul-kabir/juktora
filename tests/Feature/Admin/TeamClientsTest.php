<?php

use App\Models\Client;
use App\Models\TeamMember;
use Illuminate\Support\Facades\Storage;

beforeEach(fn () => Storage::fake('public', ['url' => 'http://localhost/storage']));

it('creates a team member with photo and links, replaces and removes the photo', function () {
    $data = asAdmin()->post('/api/v1/admin/team', [
        'name' => t('Rana', 'রানা'), 'position' => t('CEO', 'সিইও'), 'bio' => t('Founder'),
        'links' => [['type' => 'linkedin', 'url' => 'https://linkedin.com/in/rana'], ['type' => 'website', 'url' => 'https://juktora.com']],
        'photo' => upload('valid.jpg'),
    ], ['Accept' => 'application/json'])->assertCreated()->json('data');
    $member = TeamMember::find($data['id']);
    $old = $member->photo;
    Storage::disk('public')->assertExists($old);
    expect($data['links'])->toHaveCount(2)->and($data['photo'])->toStartWith('http://localhost/storage/team/');

    asAdmin()->post("/api/v1/admin/team/{$member->id}", ['_method' => 'PUT', 'photo' => upload('valid.png')], ['Accept' => 'application/json'])->assertOk();
    Storage::disk('public')->assertMissing($old);
    $new = $member->fresh()->photo;

    asAdmin()->post("/api/v1/admin/team/{$member->id}", ['_method' => 'PUT', 'remove_photo' => 1], ['Accept' => 'application/json'])->assertOk()->assertJsonPath('data.photo', null);
    Storage::disk('public')->assertMissing($new);
});

it('validates team links', function () {
    asAdmin()->postJson('/api/v1/admin/team', ['name' => t('A'), 'position' => t('B'), 'links' => [['type' => 'myspace', 'url' => 'https://x.com']]])->assertStatus(422)->assertJsonValidationErrors('links.0.type');
    asAdmin()->postJson('/api/v1/admin/team', ['name' => t('A'), 'position' => t('B'), 'links' => [['type' => 'website', 'url' => 'javascript:alert(1)']]])->assertStatus(422);
    asAdmin()->postJson('/api/v1/admin/team', ['name' => t('A'), 'position' => t('B'), 'links' => array_fill(0, 6, ['type' => 'website', 'url' => 'https://x.com'])])->assertStatus(422);
    asAdmin()->postJson('/api/v1/admin/team', ['name' => t('A'), 'position' => t('B'), 'links' => [['type' => 'email', 'url' => 'mailto:a@b.com']]])->assertCreated();
});

it('deletes the team member photo with the record', function () {
    $id = asAdmin()->post('/api/v1/admin/team', ['name' => t('A'), 'position' => t('B'), 'photo' => upload('valid.jpg')], ['Accept' => 'application/json'])->json('data.id');
    $path = TeamMember::find($id)->photo;
    asAdmin()->deleteJson("/api/v1/admin/team/$id")->assertOk();
    Storage::disk('public')->assertMissing($path);
});

it('lists active team members publicly in order', function () {
    TeamMember::factory()->create(['sort_order' => 2, 'name' => t('Second')]);
    TeamMember::factory()->create(['sort_order' => 1, 'name' => t('First')]);
    TeamMember::factory()->create(['is_active' => false]);
    $this->getJson('/api/v1/team')->assertOk()->assertJsonCount(2, 'data')->assertJsonPath('data.0.name', 'First')
        ->assertJsonStructure(['data' => [['id', 'name', 'position', 'bio', 'photo', 'links']]]);
});

it('manages client logos', function () {
    $id = asAdmin()->post('/api/v1/admin/clients', ['name' => 'Acme', 'website' => 'https://acme.test', 'logo' => upload('valid.png')], ['Accept' => 'application/json'])->assertCreated()->json('data.id');
    $old = Client::find($id)->logo;
    asAdmin()->post("/api/v1/admin/clients/$id", ['_method' => 'PUT', 'logo' => upload('valid.webp')], ['Accept' => 'application/json'])->assertOk();
    Storage::disk('public')->assertMissing($old);
    $new = Client::find($id)->logo;
    asAdmin()->deleteJson("/api/v1/admin/clients/$id")->assertOk();
    Storage::disk('public')->assertMissing($new);
    asAdmin()->postJson('/api/v1/admin/clients', ['name' => ''])->assertStatus(422);
});

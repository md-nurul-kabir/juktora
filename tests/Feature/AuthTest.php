<?php

use App\Models\User;

it('logs in with valid credentials and returns roles and permissions', function () {
    seedRoles();
    $user = User::factory()->create(['email' => 'a@juktora.test']);
    $user->assignRole('editor');
    $this->postJson('/api/login', ['email' => 'a@juktora.test', 'password' => 'password'], ['Referer' => 'http://localhost/login'])->assertOk()
        ->assertJsonPath('data.roles', ['editor'])->assertJsonPath('data.permissions', fn ($p) => in_array('projects.manage', $p, true));
});

it('uses the same message for unknown users and wrong passwords', function () {
    User::factory()->create(['email' => 'a@juktora.test']);
    $wrong = $this->postJson('/api/login', ['email' => 'a@juktora.test', 'password' => 'nope'])->assertUnauthorized()->json('message');
    $unknown = $this->postJson('/api/login', ['email' => 'zz@juktora.test', 'password' => 'nope'])->assertUnauthorized()->json('message');
    expect($wrong)->toBe($unknown);
});

it('throttles login attempts', function () {
    foreach (range(1, 6) as $i) {
        $this->postJson('/api/login', ['email' => 'x@juktora.test', 'password' => 'nope']);
    }
    $this->postJson('/api/login', ['email' => 'x@juktora.test', 'password' => 'nope'])->assertStatus(429);
});

it('logs out', function () {
    $this->actingAs(User::factory()->create())->postJson('/api/logout', [], ['Referer' => 'http://localhost/admin'])->assertOk();
});

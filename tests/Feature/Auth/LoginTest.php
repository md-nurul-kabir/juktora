<?php

use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(fn () => $this->seed(RolePermissionSeeder::class));

it('expires inactive login sessions after 24 hours', function () {
    expect(config('session.lifetime'))->toBe(1440)
        ->and(config('session.expire_on_close'))->toBeFalse();
});

it("logs a user in with valid credentials", function () {
    $user = User::factory()->create(["password" => bcrypt("password")]);
    $user->assignRole("editor");

    $response = $this->withHeader('Origin', 'http://localhost')->postJson("/api/login", [
        "email" => $user->email,
        "password" => "password",
    ]);

    $response->assertOk()
        ->assertJsonPath("data.email", $user->email)
        ->assertJsonPath("message", "Logged in successfully.");

    $this->assertAuthenticatedAs($user);
});

it("rejects invalid credentials", function () {
    $user = User::factory()->create(["password" => bcrypt("password")]);

    $this->withHeader('Origin', 'http://localhost')->postJson("/api/login", [
        "email" => $user->email,
        "password" => "wrong-password",
    ])->assertStatus(401);
});

it("logs an authenticated user out", function () {
    $user = User::factory()->create();

    $this->actingAs($user)->withHeader('Origin', 'http://localhost')
        ->postJson("/api/logout")
        ->assertOk()
        ->assertJsonPath("message", "Logged out successfully.");
});

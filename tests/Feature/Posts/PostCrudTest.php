<?php

use App\Models\Post;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(fn () => $this->seed(RolePermissionSeeder::class));

it("lets an editor create a post", function () {
    $editor = User::factory()->create();
    $editor->assignRole("editor");

    $response = $this->actingAs($editor)->postJson("/api/v1/admin/posts", [
        "title" => "Our New Denim Line",
        "body" => "<p>Full announcement body.</p>",
        "excerpt" => "Short teaser.",
        "status" => "draft",
    ]);

    $response->assertCreated()
        ->assertJsonPath("data.title", "Our New Denim Line")
        ->assertJsonPath("data.status", "draft");

    $this->assertDatabaseHas("posts", ["title" => "Our New Denim Line", "user_id" => $editor->id]);
});

it("prevents an editor from deleting a post", function () {
    $editor = User::factory()->create();
    $editor->assignRole("editor");

    $post = Post::factory()->for($editor)->create();

    $this->actingAs($editor)
        ->deleteJson("/api/v1/admin/posts/{$post->id}")
        ->assertForbidden();
});

it("lets an admin delete any post", function () {
    $admin = User::factory()->create();
    $admin->assignRole("admin");

    $post = Post::factory()->create();

    $this->actingAs($admin)
        ->deleteJson("/api/v1/admin/posts/{$post->id}")
        ->assertOk();

    $this->assertDatabaseMissing("posts", ["id" => $post->id]);
});

it("publishes a post and sets published_at", function () {
    $editor = User::factory()->create();
    $editor->assignRole("editor");

    $post = Post::factory()->for($editor)->create(["status" => "draft", "published_at" => null]);

    $this->actingAs($editor)
        ->postJson("/api/v1/admin/posts/{$post->id}/publish")
        ->assertOk()
        ->assertJsonPath("data.status", "published");

    expect($post->fresh()->published_at)->not->toBeNull();
});

it("blocks guests from the admin posts endpoint", function () {
    $this->getJson("/api/v1/admin/posts")->assertUnauthorized();
});

it("lists only published posts on the public endpoint", function () {
    Post::factory()->create(["status" => "draft", "published_at" => null]);
    Post::factory()->create(["status" => "published", "published_at" => now()->subDay()]);

    $response = $this->getJson("/api/v1/posts");

    $response->assertOk();
    expect($response->json("data.data"))->toHaveCount(1);
});

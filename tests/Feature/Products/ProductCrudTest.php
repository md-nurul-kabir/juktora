<?php

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;

beforeEach(fn () => $this->seed(RolePermissionSeeder::class));

it("prevents an editor from managing products", function () {
    $editor = User::factory()->create();
    $editor->assignRole("editor");

    $this->actingAs($editor)->postJson("/api/v1/admin/products", [
        "name" => "Test Hoodie",
        "product_category_id" => ProductCategory::factory()->create()->id,
        "subcategory" => "Hoodies",
    ])->assertForbidden();
});

it("lets an admin create a product", function () {
    $admin = User::factory()->create();
    $admin->assignRole("admin");

    $this->actingAs($admin)->postJson("/api/v1/admin/products", [
        "name" => "Test Hoodie",
        "product_category_id" => ProductCategory::factory()->create()->id,
        "subcategory" => "Hoodies",
    ])->assertCreated()
        ->assertJsonPath("data.name", "Test Hoodie");
});

it("lists products publicly without auth", function () {
    Product::factory()->create();

    $this->getJson("/api/v1/products")->assertOk();
});

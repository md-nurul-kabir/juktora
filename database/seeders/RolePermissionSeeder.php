<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        $permissions = [
            "posts.create",
            "posts.update",
            "posts.publish",
            "posts.delete",
            "clients.manage",
            "products.manage",
            "product-categories.manage",
            "post-categories.manage",
            "carousel.manage",
            "banners.manage",
            "stats.manage",
            "pages.manage",
            "homepage.manage",
            "faqs.manage",
            "messages.manage",
            "uploads.create",
            "settings.manage",
            "users.manage",
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(["name" => $permission]);
        }

        $admin = Role::firstOrCreate(["name" => "admin"]);
        $admin->syncPermissions($permissions);

        $editor = Role::firstOrCreate(["name" => "editor"]);
        $editor->syncPermissions(['posts.create', 'posts.update', 'posts.publish', 'uploads.create']);
    }
}

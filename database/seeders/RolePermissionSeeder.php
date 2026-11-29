<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public const CONTENT = [
        'projects.manage', 'services.manage', 'team.manage', 'pricing.manage', 'project-categories.manage',
        'pages.manage', 'faqs.manage', 'clients.manage', 'inquiries.manage', 'uploads.create',
        'posts.create', 'posts.update', 'posts.publish',
    ];

    public const ADMIN_ONLY = ['posts.delete', 'settings.manage', 'users.manage'];

    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();
        $all = [...self::CONTENT, ...self::ADMIN_ONLY];
        foreach ($all as $permission) {
            Permission::firstOrCreate(['name' => $permission, 'guard_name' => 'web']);
        }
        Permission::whereNotIn('name', $all)->delete();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web'])->syncPermissions($all);
        Role::firstOrCreate(['name' => 'editor', 'guard_name' => 'web'])->syncPermissions(self::CONTENT);
        app(PermissionRegistrar::class)->forgetCachedPermissions();
    }
}

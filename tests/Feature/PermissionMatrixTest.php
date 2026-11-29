<?php

use App\Models\User;
use Spatie\Permission\Models\Permission;

/** [method, uri, admin, editor, no-role user] expected statuses */
dataset('matrix', [
    ['GET', '/api/v1/admin/services', 200, 200, 403],
    ['GET', '/api/v1/admin/projects', 200, 200, 403],
    ['GET', '/api/v1/admin/project-categories', 200, 200, 403],
    ['GET', '/api/v1/admin/team', 200, 200, 403],
    ['GET', '/api/v1/admin/pricing-plans', 200, 200, 403],
    ['GET', '/api/v1/admin/clients', 200, 200, 403],
    ['GET', '/api/v1/admin/faqs', 200, 200, 403],
    ['GET', '/api/v1/admin/stats', 200, 200, 403],
    ['GET', '/api/v1/admin/pages', 200, 200, 403],
    ['GET', '/api/v1/admin/inquiries', 200, 200, 403],
    ['GET', '/api/v1/admin/posts', 200, 200, 403],
    ['GET', '/api/v1/admin/settings', 200, 403, 403],
    ['PUT', '/api/v1/admin/settings', 422, 403, 403],
    ['POST', '/api/v1/admin/settings/image', 422, 403, 403],
    ['GET', '/api/v1/admin/users', 200, 403, 403],
    ['POST', '/api/v1/admin/uploads/image', 422, 422, 403],
    ['GET', '/api/v1/admin/dashboard', 200, 200, 200],
    ['GET', '/api/v1/admin/meta', 200, 200, 200],
]);

it('enforces the role × endpoint matrix', function (string $method, string $uri, int $admin, int $editor, int $none) {
    seedRoles();
    $users = ['admin' => tap(User::factory()->create())->assignRole('admin'), 'editor' => tap(User::factory()->create())->assignRole('editor'), 'none' => User::factory()->create()];
    foreach (['admin' => $admin, 'editor' => $editor, 'none' => $none] as $role => $status) {
        $this->actingAs($users[$role])->json($method, $uri)->assertStatus($status);
    }
})->with('matrix');

it('rejects guests on every admin endpoint', function (string $method, string $uri) {
    $this->json($method, $uri)->assertUnauthorized();
})->with('matrix');

it('only has the Juktora permissions', function () {
    seedRoles();
    $names = Permission::pluck('name')->all();
    expect($names)->not->toContain('products.manage', 'machines.manage', 'carousel.manage', 'banners.manage', 'product-categories.manage', 'post-categories.manage', 'homepage.manage', 'messages.manage')
        ->and($names)->toContain('projects.manage', 'inquiries.manage', 'settings.manage', 'users.manage', 'posts.delete');
});

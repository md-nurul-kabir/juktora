<?php

use App\Models\User;
use Spatie\Permission\Models\Role;

it('allows an authenticated admin to update their password', function () {
    Role::firstOrCreate(['name' => 'admin']);

    $user = User::factory()->create([
        'password' => bcrypt('old-password-123'),
    ]);

    $user->assignRole('admin');

    $this->actingAs($user)
        ->postJson('/api/v1/admin/update-password', [
            'old_password' => 'old-password-123',
            'new_password' => 'new-password-456',
        ])
        ->assertOk()
        ->assertJsonPath('message', 'Password updated successfully.');

    $this->assertTrue(password_verify('new-password-456', $user->fresh()->password));
});

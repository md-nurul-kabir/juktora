<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * local/testing: demo accounts admin@juktora.com / editor@juktora.com (password "password").
 * Other environments: creates the first admin only from ADMIN_EMAIL + ADMIN_PASSWORD when set.
 * Never deploy the demo credentials.
 */
class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment(['local', 'testing'])) {
            User::firstOrCreate(['email' => 'admin@juktora.com'], ['name' => 'Juktora Admin', 'password' => 'password'])->syncRoles(['admin']);
            User::firstOrCreate(['email' => 'editor@juktora.com'], ['name' => 'Juktora Editor', 'password' => 'password'])->syncRoles(['editor']);

            return;
        }

        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');
        if ($email && $password && strlen($password) >= 12) {
            User::firstOrCreate(['email' => $email], ['name' => 'Administrator', 'password' => $password])->syncRoles(['admin']);
        }
    }
}

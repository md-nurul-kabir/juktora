<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ["email" => "admin@bdknitwears.com"],
            ["name" => "BD Knitwears Admin", "password" => bcrypt("bdknitwears@2026")]
        );
        $admin->assignRole("admin");

        $editor = User::firstOrCreate(
            ["email" => "editor@bdknitwears.com"],
            ["name" => "BD Knitwears Editor", "password" => bcrypt("bdknitwears@2026")]
        );
        $editor->assignRole("editor");
    }
}

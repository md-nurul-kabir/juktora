<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('settings')
            ->whereIn('key', ['site_name', 'seo_default_title'])
            ->whereIn('value', ['LSA Apparels', 'Bd Knitwears'])
            ->update(['value' => 'BD Knitwears']);

        foreach ([
            'admin@lsaapparels.com' => 'admin@bdknitwears.com',
            'editor@lsaapparels.com' => 'editor@bdknitwears.com',
        ] as $oldEmail => $newEmail) {
            if (! DB::table('users')->where('email', $newEmail)->exists()) {
                DB::table('users')->where('email', $oldEmail)->update([
                    'email' => $newEmail,
                    'name' => $oldEmail === 'admin@lsaapparels.com' ? 'BD Knitwears Admin' : 'BD Knitwears Editor',
                ]);
            }
        }
    }

    public function down(): void
    {
        // Brand updates are intentionally irreversible to preserve administrator edits.
    }
};

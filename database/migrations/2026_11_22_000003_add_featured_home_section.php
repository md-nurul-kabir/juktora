<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::table('home_sections')->where('key', 'featured')->exists()) {
            return;
        }

        DB::table('home_sections')->where('sort_order', '>=', 2)->increment('sort_order');
        DB::table('home_sections')->insert([
            'key' => 'featured',
            'title' => 'Featured',
            'highlight' => 'content',
            'subtitle' => 'Selected products and sourcing stories from our team.',
            'item_limit' => 8,
            'config' => json_encode(['include_posts' => true, 'include_products' => true]),
            'is_visible' => true,
            'sort_order' => 2,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function down(): void
    {
        DB::table('home_sections')->where('key', 'featured')->delete();
    }
};

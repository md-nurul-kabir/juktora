<?php

namespace Database\Seeders;

use App\Models\HomeSection;
use Illuminate\Database\Seeder;

class HomeSectionSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            ['hero', 'Sourcing made clear', null, 4, [], 1],
            ['featured', 'Featured', 'content', 8, ['include_posts' => true, 'include_products' => true], 2],
            ['showcase', 'Garments', 'Showcase', 6, ['source' => 'featured', 'category_slug' => null], 3],
            ['latest_read', 'Latest', 'Read', 5, ['about_title' => 'About', 'about_highlight' => 'Us'], 4],
            ['latest_posts', 'Latest', 'posts', 12, [], 5],
        ] as [$key, $title, $highlight, $limit, $config, $order]) {
            HomeSection::firstOrCreate(['key' => $key], [
                'title' => $title,
                'highlight' => $highlight,
                'item_limit' => $limit,
                'config' => $config,
                'is_visible' => true,
                'sort_order' => $order,
            ]);
        }
    }
}

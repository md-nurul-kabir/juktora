<?php

namespace Database\Seeders;

use App\Models\SitePage;
use Illuminate\Database\Seeder;

class SitePageSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'about' => ['About our sourcing work', 'A practical partner for garment development and sourcing.', ['highlights' => [], 'services' => [], 'values' => []]],
            'quality' => ['Quality coordination', 'Clear checks from sample review through shipment.', ['process_steps' => [], 'commitments' => []]],
            'clients' => ['Our partners', 'A space to introduce the businesses we work with.', []],
        ] as $slug => [$title, $subtitle, $sections]) {
            SitePage::firstOrCreate(['slug' => $slug], [
                'title' => $title,
                'subtitle' => $subtitle,
                'body' => '<p>Replace this editable placeholder with your company information.</p>',
                'sections' => $sections,
            ]);
        }
    }
}

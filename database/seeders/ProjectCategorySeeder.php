<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['web-apps', 'Web Apps', 'ওয়েব অ্যাপ'],
            ['mobile-apps', 'Mobile Apps', 'মোবাইল অ্যাপ'],
            ['saas-ai', 'SaaS & AI', 'স্যাস ও এআই'],
            ['erp-inventory', 'ERP & Inventory', 'ইআরপি ও ইনভেন্টরি'],
            ['e-commerce', 'E-commerce', 'ই-কমার্স'],
            ['education', 'Education', 'শিক্ষা'],
            ['real-estate', 'Real Estate', 'রিয়েল এস্টেট'],
            ['business-websites', 'Business Websites', 'বিজনেস ওয়েবসাইট'],
        ];
        foreach ($categories as $index => [$slug, $en, $bn]) {
            ProjectCategory::firstOrCreate(['slug' => $slug], ['name' => ['en' => $en, 'bn' => $bn], 'sort_order' => $index + 1, 'is_active' => true]);
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\TeamMember;
use Illuminate\Database\Seeder;

/** Local/testing only: clearly-labelled sample records without images. */
class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $samples = [
            ['sample-project-one', 'web-apps', 'web-application-development', ['Laravel', 'Vue', 'MySQL']],
            ['sample-project-two', 'erp-inventory', 'inventory-stock-management', ['Laravel', 'Tailwind CSS']],
            ['sample-project-three', 'mobile-apps', 'mobile-app-development', ['Flutter', 'Firebase']],
        ];
        foreach ($samples as $index => [$slug, $category, $service, $tech]) {
            if (Project::where('slug', $slug)->exists()) {
                continue;
            }
            $n = $index + 1;
            $project = Project::create([
                'slug' => $slug,
                'title' => ['en' => "Sample project $n", 'bn' => "নমুনা প্রজেক্ট $n"],
                'summary' => ['en' => 'Placeholder project — replace it from the admin panel.', 'bn' => 'নমুনা প্রজেক্ট — অ্যাডমিন প্যানেল থেকে পরিবর্তন করুন।'],
                'description' => ['en' => '<p>This is sample content for local development. Replace or delete it before launch.</p>'],
                'project_category_id' => ProjectCategory::where('slug', $category)->value('id'),
                'tech_stack' => $tech,
                'is_featured' => true,
                'is_active' => true,
                'sort_order' => $n,
            ]);
            $project->services()->sync(Service::where('slug', $service)->pluck('id'));
        }

        if (! TeamMember::exists()) {
            foreach (['CEO', 'Software Engineer', 'Frontend Developer', 'QA Engineer'] as $index => $position) {
                TeamMember::create([
                    'name' => ['en' => 'Sample Member '.($index + 1), 'bn' => 'নমুনা সদস্য '.($index + 1)],
                    'position' => ['en' => $position],
                    'bio' => ['en' => 'Placeholder profile — replace it from the admin panel.'],
                    'links' => [],
                    'is_active' => true,
                    'sort_order' => $index + 1,
                ]);
            }
        }
    }
}

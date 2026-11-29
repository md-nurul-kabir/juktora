<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\PricingPlan;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class MetaController extends Controller
{
    public function __invoke(): JsonResponse
    {
        $options = fn (string $group) => collect(config("site.inquiry.$group"))->map(fn ($key) => ['key' => $key, 'label' => __("inquiry.$group.$key", [], 'en')])->all();

        return ApiResponse::success([
            'icons' => config('site.icons'),
            'theme_presets' => config('site.theme.presets'),
            'locales' => config('site.locales'),
            'team_link_types' => config('site.team_link_types'),
            'budgets' => $options('budgets'),
            'timelines' => $options('timelines'),
            'statuses' => config('site.inquiry.statuses'),
            'pages' => config('site.pages'),
            'media' => config('site.media'),
            'services' => Service::query()->ordered()->get()->map(fn ($s) => ['id' => $s->id, 'name' => $s->getTranslation('title', 'en'), 'slug' => $s->slug])->all(),
            'project_categories' => ProjectCategory::query()->ordered()->get()->map(fn ($c) => ['id' => $c->id, 'name' => $c->getTranslation('name', 'en'), 'slug' => $c->slug])->all(),
            'pricing_plans' => PricingPlan::query()->ordered()->get()->map(fn ($p) => ['id' => $p->id, 'name' => $p->getTranslation('name', 'en'), 'slug' => $p->slug])->all(),
        ], 'Admin metadata retrieved successfully.');
    }
}

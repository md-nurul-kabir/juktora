<?php

namespace App\Actions\Site;

use App\Http\Resources\ClientResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\PricingPlanResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\SitePageResource;
use App\Http\Resources\TeamMemberResource;
use App\Models\Client;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\SitePage;
use App\Models\TeamMember;
use App\Support\SiteSettings;
use Illuminate\Http\Request;

class BuildHomePayload
{
    public function handle(Request $request): array
    {
        $page = SitePage::where('slug', 'home')->first();
        $sections = $page?->localizedSections() ?? [];
        $points = array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) SiteSettings::get('hero_points')) ?: [])));

        return [
            'page' => $page ? (new SitePageResource($page))->resolve($request) : null,
            'hero' => [
                'eyebrow' => SiteSettings::get('hero_eyebrow'),
                'title' => SiteSettings::get('hero_title'),
                'highlight' => SiteSettings::get('hero_highlight'),
                'lead' => SiteSettings::get('hero_lead'),
                'points' => array_slice($points, 0, 4),
            ],
            'featured_services' => ServiceResource::collection(Service::active()->where('type', 'service')->where('is_featured', true)->ordered()->get())->resolve($request),
            'sectors' => ServiceResource::collection(Service::active()->where('type', 'sector')->ordered()->get())->resolve($request),
            'featured_projects' => ProjectResource::collection(
                Project::active()->where('is_featured', true)->with(['category', 'cover', 'images', 'services'])->ordered()->limit(6)->get()
            )->resolve($request),
            'industries' => array_values($sections['industries'] ?? []),
            'process_steps' => array_values($sections['process_steps'] ?? []),
            'pricing_teaser' => PricingPlanResource::collection(PricingPlan::active()->ordered()->limit(3)->get())->resolve($request),
            'team_teaser' => TeamMemberResource::collection(TeamMember::active()->ordered()->limit(4)->get())->resolve($request),
            'faqs' => FaqResource::collection(Faq::active()->ordered()->limit(6)->get())->resolve($request),
            'clients' => ClientResource::collection(Client::active()->ordered()->get())->resolve($request),
        ];
    }
}

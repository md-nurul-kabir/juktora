<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Http\Resources\ClientResource;
use App\Http\Resources\FaqResource;
use App\Http\Resources\PricingPlanResource;
use App\Http\Resources\ProjectCategoryResource;
use App\Http\Resources\ProjectResource;
use App\Http\Resources\ServiceResource;
use App\Http\Resources\StatResource;
use App\Http\Resources\TeamMemberResource;
use App\Models\Client;
use App\Models\Faq;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\ProjectCategory;
use App\Models\Service;
use App\Models\Stat;
use App\Models\TeamMember;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    private const PROJECT_WITH = ['category', 'cover', 'images', 'services'];

    public function services(Request $request): JsonResponse
    {
        $query = Service::active()->ordered()->when($request->filled('search'), fn ($q) => $q->searchTranslated($request->string('search')->limit(100)->toString(), ['title', 'short_description']));

        return ApiResponse::success(ServiceResource::collection($query->get()), 'Services retrieved successfully.');
    }

    public function service(Request $request, string $slug): JsonResponse
    {
        $service = Service::active()->where('slug', $slug)->firstOrFail();
        $related = $service->projects()->active()->with(self::PROJECT_WITH)->ordered()->limit(3)->get();

        return ApiResponse::success([
            ...(new ServiceResource($service))->resolve($request),
            'related_projects' => ProjectResource::collection($related)->resolve($request),
        ], 'Service retrieved successfully.');
    }

    public function projectCategories(): JsonResponse
    {
        $categories = ProjectCategory::active()->withCount(['projects' => fn ($q) => $q->where('is_active', true)])->ordered()->get();

        return ApiResponse::success(ProjectCategoryResource::collection($categories), 'Categories retrieved successfully.');
    }

    public function projects(Request $request): JsonResponse
    {
        $request->validate(['category' => ['nullable', 'string', 'max:160'], 'service' => ['nullable', 'string', 'max:160'], 'search' => ['nullable', 'string', 'max:100'], 'page' => ['nullable', 'integer', 'min:1']]);
        $query = Project::active()->with(self::PROJECT_WITH)
            ->when($request->filled('category'), fn ($q) => $q->whereHas('category', fn ($c) => $c->where('slug', $request->input('category'))->where('is_active', true)))
            ->when($request->filled('service'), fn ($q) => $q->whereHas('services', fn ($s) => $s->where('slug', $request->input('service'))))
            ->when($request->filled('search'), fn ($q) => $q->searchTranslated($request->input('search'), ['title', 'summary']))
            ->ordered();

        return ApiResponse::paginated(ProjectResource::collection($query->paginate(12)), 'Projects retrieved successfully.');
    }

    public function project(Request $request, string $slug): JsonResponse
    {
        $project = Project::active()->with(self::PROJECT_WITH)->where('slug', $slug)->firstOrFail();
        $ordered = Project::active()->ordered()->get(['id', 'slug', 'title']);
        $index = $ordered->search(fn ($p) => $p->id === $project->id);
        $neighbour = fn ($p) => $p ? ['title' => $p->getTranslation('title', app()->getLocale()), 'slug' => $p->slug] : null;

        return ApiResponse::success([
            ...(new ProjectResource($project))->resolve($request),
            'previous' => $neighbour($index > 0 ? $ordered[$index - 1] : null),
            'next' => $neighbour($ordered[$index + 1] ?? null),
        ], 'Project retrieved successfully.');
    }

    public function pricing(): JsonResponse
    {
        return ApiResponse::success(PricingPlanResource::collection(PricingPlan::active()->ordered()->get()), 'Pricing plans retrieved successfully.');
    }

    public function team(): JsonResponse
    {
        return ApiResponse::success(TeamMemberResource::collection(TeamMember::active()->ordered()->get()), 'Team retrieved successfully.');
    }

    public function faqs(): JsonResponse
    {
        return ApiResponse::success(FaqResource::collection(Faq::active()->ordered()->get()), 'FAQs retrieved successfully.');
    }

    public function clients(): JsonResponse
    {
        return ApiResponse::success(ClientResource::collection(Client::active()->ordered()->get()), 'Clients retrieved successfully.');
    }

    public function stats(): JsonResponse
    {
        return ApiResponse::success(StatResource::collection(Stat::active()->ordered()->get()), 'Stats retrieved successfully.');
    }
}

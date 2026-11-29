<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Pages\UpdatePageHeroImage;
use App\Actions\Pages\UpdateSitePage;
use App\Http\Requests\Admin\SitePageRequest;
use App\Http\Resources\Admin\AdminSitePageResource;
use App\Models\SitePage;
use App\Rules\ValidImage;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SitePageController extends AdminController
{
    public function index(): JsonResponse
    {
        $this->authorize('viewAny', SitePage::class);
        $pages = collect(array_keys(config('site.pages')))->map(function ($slug) {
            $page = SitePage::firstOrNew(['slug' => $slug]);

            return ['slug' => $slug, 'title' => $page->exists ? $page->getTranslation('title', 'en') : ucfirst($slug), 'bn_missing' => $page->exists ? $page->bnMissing() : []];
        });

        return ApiResponse::success($pages->values()->all(), 'Pages retrieved successfully.');
    }

    public function show(string $slug): JsonResponse
    {
        $this->authorize('view', SitePage::class);
        abort_unless(array_key_exists($slug, config('site.pages')), 404);
        $page = SitePage::firstOrNew(['slug' => $slug], ['title' => ['en' => ucfirst($slug)]]);

        return ApiResponse::success(new AdminSitePageResource($page), 'Page retrieved successfully.');
    }

    public function update(SitePageRequest $request, string $slug, UpdateSitePage $action): JsonResponse
    {
        abort_unless(array_key_exists($slug, config('site.pages')), 404);

        return ApiResponse::success(new AdminSitePageResource($action->handle($slug, $request->toData())->refresh()), 'Page saved successfully.');
    }

    public function heroImage(Request $request, string $slug, UpdatePageHeroImage $action): JsonResponse
    {
        $this->authorize('update', SitePage::class);
        abort_unless(array_key_exists($slug, config('site.pages')), 404);
        $request->validate(['image' => ['required', 'file', new ValidImage]]);
        $page = SitePage::firstOrCreate(['slug' => $slug], ['title' => ['en' => ucfirst($slug)]]);

        return ApiResponse::success(new AdminSitePageResource($action->handle($page, $request->file('image'))), 'Hero image uploaded successfully.', 201);
    }

    public function deleteHeroImage(string $slug, UpdatePageHeroImage $action): JsonResponse
    {
        $this->authorize('update', SitePage::class);
        $page = SitePage::where('slug', $slug)->firstOrFail();

        return ApiResponse::success(new AdminSitePageResource($action->handle($page, null)), 'Hero image removed.');
    }
}

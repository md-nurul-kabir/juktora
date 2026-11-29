<?php

namespace App\Http\Controllers\Api\Public;

use App\Actions\Site\BuildHomePayload;
use App\Actions\Site\BuildLayoutPayload;
use App\Http\Controllers\Controller;
use App\Http\Resources\SitePageResource;
use App\Models\SitePage;
use App\Support\ApiResponse;
use App\Support\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SiteController extends Controller
{
    public function layout(BuildLayoutPayload $action): JsonResponse
    {
        return ApiResponse::success($action->handle(), 'Layout retrieved successfully.');
    }

    public function home(Request $request, BuildHomePayload $action): JsonResponse
    {
        return ApiResponse::success($action->handle($request), 'Home page retrieved successfully.');
    }

    public function settings(): JsonResponse
    {
        return ApiResponse::success(SiteSettings::publicValues(app()->getLocale()), 'Settings retrieved successfully.');
    }

    public function page(string $slug): JsonResponse
    {
        abort_unless(array_key_exists($slug, config('site.pages')), 404);

        return ApiResponse::success(new SitePageResource(SitePage::where('slug', $slug)->firstOrFail()), 'Page retrieved successfully.');
    }
}

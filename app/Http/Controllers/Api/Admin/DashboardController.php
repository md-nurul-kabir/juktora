<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\InquiryResource;
use App\Models\Faq;
use App\Models\Inquiry;
use App\Models\PricingPlan;
use App\Models\Project;
use App\Models\Service;
use App\Models\SitePage;
use App\Models\TeamMember;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $canInquiries = $user->can('inquiries.manage');

        return ApiResponse::success([
            'counts' => [
                'projects' => Project::count(),
                'services' => Service::count(),
                'team' => TeamMember::count(),
                'pricing_plans' => PricingPlan::count(),
                'new_inquiries' => $canInquiries ? Inquiry::where('status', 'new')->count() : null,
            ],
            'missing_bn' => [
                'services' => Service::missingBn()->count(),
                'projects' => Project::missingBn()->count(),
                'team' => TeamMember::missingBn()->count(),
                'pricing_plans' => PricingPlan::missingBn()->count(),
                'faqs' => Faq::missingBn()->count(),
                'pages' => SitePage::missingBn()->count(),
            ],
            'latest_inquiries' => $canInquiries ? InquiryResource::collection(Inquiry::latest('id')->limit(5)->get())->resolve($request) : [],
        ], 'Dashboard retrieved successfully.');
    }
}

<?php

namespace App\Providers;

use App\Models;
use App\Policies;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        foreach ([
            Models\Service::class => Policies\ServicePolicy::class,
            Models\ProjectCategory::class => Policies\ProjectCategoryPolicy::class,
            Models\Project::class => Policies\ProjectPolicy::class,
            Models\TeamMember::class => Policies\TeamMemberPolicy::class,
            Models\PricingPlan::class => Policies\PricingPlanPolicy::class,
            Models\Inquiry::class => Policies\InquiryPolicy::class,
            Models\Client::class => Policies\ClientPolicy::class,
            Models\Faq::class => Policies\FaqPolicy::class,
            Models\SitePage::class => Policies\SitePagePolicy::class,
            Models\Stat::class => Policies\StatPolicy::class,
            Models\Post::class => Policies\PostPolicy::class,
            Models\Setting::class => Policies\SettingPolicy::class,
            Models\User::class => Policies\UserPolicy::class,
        ] as $model => $policy) {
            Gate::policy($model, $policy);
        }

        // Role "admin" can do everything.
        Gate::before(fn (Models\User $user) => $user->hasRole('admin') ? true : null);

        RateLimiter::for('inquiries', fn (Request $request) => [
            Limit::perMinute(5)->by('inq-m:'.$request->ip()),
            Limit::perDay(30)->by('inq-d:'.$request->ip()),
        ]);
        RateLimiter::for('login', fn (Request $request) => Limit::perMinute(6)->by('login:'.$request->ip().'|'.strtolower((string) $request->input('email'))));
        RateLimiter::for('test-email', fn (Request $request) => Limit::perMinute(3)->by('test-email:'.$request->user()?->id));
        RateLimiter::for('search', fn (Request $request) => Limit::perMinute(60)->by('search:'.$request->ip()));
    }
}

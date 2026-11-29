<?php

namespace App\Providers;

use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\Faq;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\PostCategory;
use App\Models\Setting;
use App\Models\User;
use App\Models\CarouselSlide;
use App\Models\Banner;
use App\Models\Stat;
use App\Models\SitePage;
use App\Models\HomeSection;
use App\Policies\ClientPolicy;
use App\Policies\ContactMessagePolicy;
use App\Policies\FaqPolicy;
use App\Policies\PostPolicy;
use App\Policies\ProductPolicy;
use App\Policies\ProductCategoryPolicy;
use App\Policies\PostCategoryPolicy;
use App\Policies\SettingPolicy;
use App\Policies\UserPolicy;
use App\Policies\CarouselSlidePolicy;
use App\Policies\BannerPolicy;
use App\Policies\StatPolicy;
use App\Policies\SitePagePolicy;
use App\Policies\HomeSectionPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        Gate::policy(Post::class, PostPolicy::class);
        Gate::policy(Client::class, ClientPolicy::class);
        Gate::policy(ContactMessage::class, ContactMessagePolicy::class);
        Gate::policy(Product::class, ProductPolicy::class);
        Gate::policy(ProductCategory::class, ProductCategoryPolicy::class);
        Gate::policy(PostCategory::class, PostCategoryPolicy::class);
        Gate::policy(Faq::class, FaqPolicy::class);
        Gate::policy(Setting::class, SettingPolicy::class);
        Gate::policy(User::class, UserPolicy::class);
        Gate::policy(CarouselSlide::class, CarouselSlidePolicy::class);
        Gate::policy(Banner::class, BannerPolicy::class);
        Gate::policy(Stat::class, StatPolicy::class);
        Gate::policy(SitePage::class, SitePagePolicy::class);
        Gate::policy(HomeSection::class, HomeSectionPolicy::class);

        // Super-admin bypass: users with the "admin" role can do everything.
        Gate::before(function (User $user) {
            return $user->hasRole("admin") ? true : null;
        });
    }
}

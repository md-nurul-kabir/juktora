<?php

use App\Http\Controllers\Api\Admin\ClientController as AdminClientController;
use App\Http\Controllers\Api\Admin\ContactMessageController;
use App\Http\Controllers\Api\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Api\Admin\PostController as AdminPostController;
use App\Http\Controllers\Api\Admin\ProductController as AdminProductController;
use App\Http\Controllers\Api\Admin\SettingController;
use App\Http\Controllers\Api\Admin\UserController;
use App\Http\Controllers\Api\Admin\DashboardController;
use App\Http\Controllers\Api\Admin\ProductCategoryController as AdminProductCategoryController;
use App\Http\Controllers\Api\Admin\PostCategoryController as AdminPostCategoryController;
use App\Http\Controllers\Api\Admin\UploadController;
use App\Http\Controllers\Api\Admin\ContentManagementController;
use App\Http\Controllers\Api\Auth\CurrentUserController;

use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Public\ClientController;
use App\Http\Controllers\Api\Public\ContactController;
use App\Http\Controllers\Api\Public\FaqController;
use App\Http\Controllers\Api\Public\PostController;
use App\Http\Controllers\Api\Public\ProductController;
use App\Http\Controllers\Api\Public\SettingController as PublicSettingController;
use App\Http\Controllers\Api\Public\HomeController;
use App\Http\Controllers\Api\Public\LayoutController;
use App\Http\Controllers\Api\Public\ProductCategoryController;
use App\Http\Controllers\Api\Public\PostCategoryController;
use App\Http\Controllers\Api\Public\BannerController;
use App\Http\Controllers\Api\Public\PopularPostController;
use App\Http\Controllers\Api\Public\SearchController;
use App\Http\Controllers\Api\Public\SitePageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Auth (Sanctum SPA - cookie based)
|--------------------------------------------------------------------------
*/
Route::post("/login", LoginController::class);

Route::middleware("auth:sanctum")->group(function () {
    Route::post("/logout", LogoutController::class);
    Route::get("/user", [CurrentUserController::class, "user"]);
    Route::get("/me", [CurrentUserController::class, "me"]);
});

/*
|--------------------------------------------------------------------------
| Public API (v1) — no auth required
|--------------------------------------------------------------------------
*/
Route::prefix("v1")->group(function () {
    Route::get('/layout', LayoutController::class);
    Route::get('/home', HomeController::class);
    Route::get('/product-categories', [ProductCategoryController::class, 'index']);
    Route::get('/post-categories', [PostCategoryController::class, 'index']);
    Route::get('/banners', [BannerController::class, 'index']);
    Route::get('/popular-posts', PopularPostController::class);
    Route::get('/search', SearchController::class)->middleware('throttle:30,1');
    Route::get('/pages/{slug}', [SitePageController::class, 'show']);
    Route::get("/products", [ProductController::class, "index"]);
    Route::get("/products/{slug}", [ProductController::class, "show"]);


    Route::get("/clients", [ClientController::class, "index"]);

    Route::get("/posts", [PostController::class, "index"]);
    Route::get("/posts/{slug}", [PostController::class, "show"]);

    Route::get("/faqs", [FaqController::class, "index"]);

    Route::get("/settings", [PublicSettingController::class, "index"]);

    Route::post("/contact", [ContactController::class, "store"])
        ->middleware("throttle:5,1");
});

/*
|--------------------------------------------------------------------------
| Admin API (v1) — requires Sanctum session + permission-based policies
|--------------------------------------------------------------------------
*/
Route::prefix("v1/admin")->middleware(["auth:sanctum"])->group(function () {
    Route::get('meta', fn () => \App\Support\ApiResponse::success(['icons' => config('site.icons')], 'Admin metadata retrieved successfully.'));
    Route::get('home-sections', [ContentManagementController::class, 'sections']);
    Route::put('home-sections/{key}', [ContentManagementController::class, 'updateSection']);
    Route::get('pages/{slug}', [ContentManagementController::class, 'page']);
    Route::put('pages/{slug}', [ContentManagementController::class, 'updatePage']);
    foreach (['carousel-slides', 'banners', 'stats'] as $module) {
        Route::get($module, [ContentManagementController::class, 'index'])->defaults('module', $module);
        Route::post($module, [ContentManagementController::class, 'store'])->defaults('module', $module);
        Route::post($module.'/reorder', [ContentManagementController::class, 'reorder'])->defaults('module', $module);
        Route::get($module.'/{id}', [ContentManagementController::class, 'show'])->defaults('module', $module);
        Route::put($module.'/{id}', [ContentManagementController::class, 'update'])->defaults('module', $module);
        Route::delete($module.'/{id}', [ContentManagementController::class, 'destroy'])->defaults('module', $module);
    }
    Route::get('dashboard', DashboardController::class);
    Route::post('uploads/image', [UploadController::class, 'image']);
    Route::apiResource("posts", AdminPostController::class);
    Route::post("posts/{post}/publish", [AdminPostController::class, "publish"]);
    Route::post("posts/{post}/unpublish", [AdminPostController::class, "unpublish"]);

    Route::apiResource("clients", AdminClientController::class);
    Route::apiResource("products", AdminProductController::class);
    Route::post('product-categories/reorder', [AdminProductCategoryController::class, 'reorder']);
    Route::apiResource('product-categories', AdminProductCategoryController::class);
    Route::apiResource('post-categories', AdminPostCategoryController::class);
    Route::post('post-categories/reorder', [AdminPostCategoryController::class, 'reorder']);
    Route::apiResource("faqs", AdminFaqController::class)->except(["show"]);
    Route::apiResource("users", UserController::class)->except(["show"]);

    Route::get("settings", [SettingController::class, "index"]);
    Route::put("settings", [SettingController::class, "upsert"]);
    Route::post("settings/image", [SettingController::class, "uploadImage"]);
    Route::post("update-password", [SettingController::class, "updatePassword"]);
    Route::put("settings/{setting}", [SettingController::class, "updateCustom"]);
    Route::delete("settings/{setting}", [SettingController::class, "destroy"]);

    Route::get("contact-messages", [ContactMessageController::class, "index"]);
    Route::post("contact-messages/{contactMessage}/read", [ContactMessageController::class, "markAsRead"]);
    Route::delete("contact-messages/{contactMessage}", [ContactMessageController::class, "destroy"]);
});

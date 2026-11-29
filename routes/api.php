<?php

use App\Http\Controllers\Api\Admin;
use App\Http\Controllers\Api\Auth\CurrentUserController;
use App\Http\Controllers\Api\Auth\LoginController;
use App\Http\Controllers\Api\Auth\LogoutController;
use App\Http\Controllers\Api\Public;
use Illuminate\Support\Facades\Route;

/*
| Auth (Sanctum SPA cookie auth)
*/
Route::post('/login', LoginController::class)->middleware('throttle:login');
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', LogoutController::class);
    Route::get('/me', CurrentUserController::class);
});

/*
| Public API (v1). Locale via ?lang= or X-Locale.
*/
Route::prefix('v1')->group(function () {
    Route::get('/layout', [Public\SiteController::class, 'layout']);
    Route::get('/home', [Public\SiteController::class, 'home']);
    Route::get('/settings', [Public\SiteController::class, 'settings']);
    Route::get('/pages/{slug}', [Public\SiteController::class, 'page']);

    Route::get('/services', [Public\CatalogController::class, 'services'])->middleware('throttle:search');
    Route::get('/services/{slug}', [Public\CatalogController::class, 'service']);
    Route::get('/project-categories', [Public\CatalogController::class, 'projectCategories']);
    Route::get('/projects', [Public\CatalogController::class, 'projects'])->middleware('throttle:search');
    Route::get('/projects/{slug}', [Public\CatalogController::class, 'project']);
    Route::get('/pricing-plans', [Public\CatalogController::class, 'pricing']);
    Route::get('/team', [Public\CatalogController::class, 'team']);
    Route::get('/faqs', [Public\CatalogController::class, 'faqs']);
    Route::get('/clients', [Public\CatalogController::class, 'clients']);
    Route::get('/stats', [Public\CatalogController::class, 'stats']);

    Route::get('/posts', [Public\PostController::class, 'index'])->middleware('throttle:search');
    Route::get('/posts/{slug}', [Public\PostController::class, 'show']);

    Route::post('/inquiries', [Public\InquiryController::class, 'store'])->middleware('throttle:inquiries');
});

/*
| Admin API (v1) — Sanctum session + policies.
*/
Route::prefix('v1/admin')->middleware('auth:sanctum')->group(function () {
    Route::get('meta', Admin\MetaController::class);
    Route::get('dashboard', Admin\DashboardController::class);
    Route::post('uploads/image', [Admin\UploadController::class, 'image']);

    foreach ([
        'services' => Admin\ServiceController::class,
        'project-categories' => Admin\ProjectCategoryController::class,
        'projects' => Admin\ProjectController::class,
        'team' => Admin\TeamMemberController::class,
        'pricing-plans' => Admin\PricingPlanController::class,
        'clients' => Admin\ClientController::class,
        'faqs' => Admin\FaqController::class,
        'stats' => Admin\StatController::class,
    ] as $uri => $controller) {
        Route::post("$uri/reorder", [$controller, 'reorder']);
        Route::apiResource($uri, $controller);
    }

    Route::post('projects/{project}/images', [Admin\ProjectImageController::class, 'store']);
    Route::post('projects/{project}/images/reorder', [Admin\ProjectImageController::class, 'reorder']);
    Route::put('projects/{project}/images/{image}', [Admin\ProjectImageController::class, 'update']);
    Route::delete('projects/{project}/images/{image}', [Admin\ProjectImageController::class, 'destroy']);
    Route::post('projects/{project}/images/{image}/cover', [Admin\ProjectImageController::class, 'cover']);

    Route::get('pages', [Admin\SitePageController::class, 'index']);
    Route::get('pages/{slug}', [Admin\SitePageController::class, 'show']);
    Route::put('pages/{slug}', [Admin\SitePageController::class, 'update']);
    Route::post('pages/{slug}/hero-image', [Admin\SitePageController::class, 'heroImage']);
    Route::delete('pages/{slug}/hero-image', [Admin\SitePageController::class, 'deleteHeroImage']);

    Route::get('inquiries/export', [Admin\InquiryController::class, 'export']);
    Route::apiResource('inquiries', Admin\InquiryController::class)->except('store');

    Route::apiResource('posts', Admin\PostController::class);
    Route::post('posts/{post}/publish', [Admin\PostController::class, 'publish']);
    Route::post('posts/{post}/unpublish', [Admin\PostController::class, 'unpublish']);

    Route::apiResource('users', Admin\UserController::class)->except('show');

    Route::get('settings', [Admin\SettingController::class, 'index']);
    Route::put('settings', [Admin\SettingController::class, 'update']);
    Route::post('settings/image', [Admin\SettingController::class, 'uploadImage']);
    Route::delete('settings/image/{key}', [Admin\SettingController::class, 'deleteImage']);
    Route::post('settings/test-email', [Admin\SettingController::class, 'testEmail'])->middleware('throttle:test-email');
    Route::post('settings/custom', [Admin\SettingController::class, 'storeCustom']);
    Route::put('settings/custom/{setting}', [Admin\SettingController::class, 'updateCustom']);
    Route::delete('settings/custom/{setting}', [Admin\SettingController::class, 'destroyCustom']);
    Route::post('update-password', [Admin\SettingController::class, 'updatePassword']);
});

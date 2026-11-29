<?php

use App\Http\Controllers\Web\SitemapController;
use App\Http\Controllers\Web\SpaController;
use Illuminate\Support\Facades\Route;

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap']);
Route::get('/robots.txt', [SitemapController::class, 'robots']);

// Every other non-API path serves the Vue SPA (with localized server-side meta).
Route::get('/{any?}', SpaController::class)->where('any', '^(?!api/|api$|storage/|sanctum/|up$|build/).*$');

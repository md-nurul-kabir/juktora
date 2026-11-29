<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

Route::get('/clear-cache', function () {
    Artisan::call('config:cache');
    Artisan::call('cache:clear');
    Artisan::call('optimize:clear');

    return response()->json([
        'message' => 'Cache cleared!',
    ]);
});

// Serve local public-disk files through the app so images work even when
// public/storage is not Laravel's optional symlink.
if (config('filesystems.disks.public.driver') === 'local') {
    Route::get('/media/{path}', function (Request $request, string $path) {
        abort_unless($request->hasValidRelativeSignature(), 404);
        abort_if(in_array('..', explode('/', str_replace('\\', '/', $path)), true), 404);

        $disk = Storage::disk('public');
        abort_unless($disk->exists($path), 404);

        return response($disk->get($path), 200, [
            'Content-Type' => $disk->mimeType($path),
            'Cache-Control' => 'public, max-age=86400',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    })->where('path', '.*')->name('media.local');
}

// Any non-API route serves the Vue SPA; Vue Router takes over client-side.
Route::view('/', 'app');
Route::view("/{any}", "app")->where("any", "^(?!api).*$");

<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Services\MediaService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UploadController extends Controller
{
    public function image(Request $request, MediaService $media): JsonResponse
    {
        abort_unless($request->user()->can('uploads.create'), 403);
        $validated = $request->validate(['image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096']]);
        $path = $media->store($validated['image'], 'posts/inline');
        return ApiResponse::success(['url' => $media->url($path)], 'Image uploaded successfully.', 201);
    }
}

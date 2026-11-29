<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Rules\ValidImage;
use App\Services\MediaService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** Inline rich-text editor images. */
class UploadController extends Controller
{
    public function image(Request $request, MediaService $media): JsonResponse
    {
        abort_unless($request->user()->can('uploads.create'), 403);
        $request->validate(['image' => ['required', 'file', new ValidImage]]);
        $stored = $media->storeImage($request->file('image'), 'editor');

        return ApiResponse::success(['url' => $media->url($stored['path']), 'width' => $stored['width'], 'height' => $stored['height']], 'Image uploaded successfully.', 201);
    }
}

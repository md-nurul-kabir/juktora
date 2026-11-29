<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CurrentUserController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        return ApiResponse::success(
            new UserResource($request->user()->load("roles")),
            "Current authenticated user."
        );
    }

    public function user()
    {
        // return ApiResponse::success(
        //     new UserResource(auth()->user()),
        //     "Current authenticated user."
        // );

        return ApiResponse::success(new UserResource(auth()->user()->load('roles', 'permissions')), 'Current authenticated user.');
    }

    public function me()
    {
        return $this->user();
    }
}

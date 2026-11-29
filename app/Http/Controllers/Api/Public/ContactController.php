<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            "name" => ["required", "string", "max:255"],
            "email" => ["required", "email", "max:255"],
            "phone" => ["nullable", "string", "max:30"],
            "subject" => ["nullable", "string", "max:255"],
            "message" => ["required", "string", "max:5000"],
        ]);

        ContactMessage::create($validated);

        return ApiResponse::success(message: "Thank you, your message has been sent.", status: 201);
    }
}

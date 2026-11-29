<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Http\Resources\ContactMessageResource;
use App\Models\ContactMessage;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class ContactMessageController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize("manage", ContactMessage::class);

        return ApiResponse::paginated(
            ContactMessageResource::collection(ContactMessage::latest()->paginate(15)),
            "Contact messages retrieved successfully."
        );
    }

    public function markAsRead(ContactMessage $contactMessage): JsonResponse
    {
        $this->authorize("manage", ContactMessage::class);

        $contactMessage->update(["is_read" => true]);

        return ApiResponse::success(new ContactMessageResource($contactMessage), "Marked as read.");
    }

    public function destroy(ContactMessage $contactMessage): JsonResponse
    {
        $this->authorize("manage", ContactMessage::class);

        $contactMessage->delete();

        return ApiResponse::success(message: "Contact message deleted successfully.");
    }
}

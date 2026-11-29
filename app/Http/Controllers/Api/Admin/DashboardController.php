<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Client;
use App\Models\ContactMessage;
use App\Models\CarouselSlide;
use App\Models\Post;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();
        $count = fn ($permission, $model, $query = null) => $user->can($permission) ? ($query ? $query() : $model::count()) : null;
        return ApiResponse::success([
            'products' => $count('products.manage', Product::class),
            'categories' => $count('product-categories.manage', ProductCategory::class),
            'posts' => $user->can('posts.create') ? Post::count() : null,
            'clients' => $count('clients.manage', Client::class),
            'active_slides' => $count('carousel.manage', CarouselSlide::class, fn () => CarouselSlide::where('is_active', true)->count()),
            'unread_messages' => $count('messages.manage', ContactMessage::class, fn () => ContactMessage::where('is_read', false)->count()),
            'recent_messages' => $user->can('messages.manage') ? ContactMessage::latest()->limit(5)->get(['id', 'name', 'subject', 'is_read', 'created_at']) : [],
        ], 'Dashboard retrieved successfully.');
    }
}

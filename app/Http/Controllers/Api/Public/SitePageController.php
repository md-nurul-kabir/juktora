<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\SitePage;
use App\Models\Stat;
use App\Services\MediaService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;

class SitePageController extends Controller
{
    public function show(string $slug): JsonResponse
    {
        abort_unless(in_array($slug, ['about', 'quality', 'clients'], true), 404);
        $page = SitePage::where('slug', $slug)->firstOrFail();
        $data = [
            'id' => $page->id, 'slug' => $page->slug, 'title' => $page->title, 'subtitle' => $page->subtitle,
            'hero_image' => app(MediaService::class)->url($page->hero_image), 'body' => $page->body,
            'sections' => $page->sections ?? [], 'meta_title' => $page->meta_title,
            'meta_description' => $page->meta_description, 'created_at' => $page->created_at,
        ];
        if ($slug === 'about') {
            $data['stats'] = Stat::where('is_active', true)->orderBy('sort_order')->get(['id', 'label', 'value', 'icon', 'sort_order']);
            $keys = ['about_profile_image', 'md_name', 'md_title', 'md_email', 'md_phone', 'md_bio'];
            $contact = Setting::public()->whereIn('key', $keys)->pluck('value', 'key')->all();
            $data['contact'] = array_replace(array_fill_keys($keys, null), $contact);
            $data['contact']['about_profile_image'] = app(MediaService::class)->url($data['contact']['about_profile_image']);
        }
        return ApiResponse::success($data, 'Page retrieved successfully.');
    }
}

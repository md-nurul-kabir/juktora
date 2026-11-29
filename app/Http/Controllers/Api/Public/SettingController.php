<?php

namespace App\Http\Controllers\Api\Public;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Services\MediaService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        $settings = Cache::remember("settings.public", 3600, function () {
            $schema = collect(config('site.settings', []))->keyBy('key');
            $stored = Setting::public()->pluck('value', 'key');
            $values = [];
            foreach ($schema->where('public', true) as $key => $definition) {
                $value = $stored->has($key) ? $stored->get($key) : $definition['default'];
                $values[$key] = match ($definition['type']) {
                    'image' => app(MediaService::class)->url($value),
                    'boolean' => filter_var($value, FILTER_VALIDATE_BOOLEAN),
                    default => $value,
                };
            }

            return $values;
        });

        return ApiResponse::success($settings, "Public settings fetched successfully.");
    }
}

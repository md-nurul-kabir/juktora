<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Settings\UpsertSetting;
use App\Http\Controllers\Controller;
use App\Http\Resources\SettingResource;
use App\Models\Setting;
use App\Services\MediaService;
use App\Support\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize("manage", Setting::class);
        $definitions = collect(config('site.settings', []));
        $stored = Setting::all()->keyBy('key');
        $values = [];
        foreach ($definitions as $definition) {
            $values[$definition['key']] = $stored->has($definition['key']) ? $stored[$definition['key']]->value : $definition['default'];
            if ($definition['type'] === 'image') {
                $values[$definition['key']] = app(MediaService::class)->url($values[$definition['key']]);
            } elseif ($definition['type'] === 'boolean') {
                $values[$definition['key']] = filter_var($values[$definition['key']], FILTER_VALIDATE_BOOLEAN);
            }
        }
        $schema = $definitions->groupBy('group')->all();
        $custom = $stored->reject(fn ($setting) => $definitions->contains('key', $setting->key))->values();

        return ApiResponse::success(['schema' => $schema, 'values' => $values, 'custom' => SettingResource::collection($custom), 'themes' => config('site.themes', [])], 'Settings retrieved successfully.');
    }

    public function upsert(Request $request, UpsertSetting $action): JsonResponse
    {
        $this->authorize("manage", Setting::class);

        if (is_array($request->input('values'))) {
            $definitions = collect(config('site.settings', []))->keyBy('key');
            $rules = ['values' => ['required', 'array:'.implode(',', $definitions->keys()->all())]];
            foreach ($definitions as $key => $definition) {
                if ($definition['type'] === 'image') { $rules['values.'.$key] = ['prohibited']; continue; }
                $rule = match ($definition['type']) {
                    'email' => 'email:rfc',
                    'url' => $key === 'header_cta_link' ? 'regex:/^(\/|https?:\/\/)/i' : 'url',
                    'number' => match ($key) {
                        'header_logo_width' => ['numeric', 'min:80', 'max:360'],
                        'header_logo_height' => ['numeric', 'min:24', 'max:120'],
                        'topbar_font_size' => ['numeric', 'min:10', 'max:24'],
                        'topbar_left_text_size' => ['numeric', 'min:10', 'max:32'],
                        default => 'numeric',
                    },
                    'boolean' => 'boolean',
                    'select' => Rule::exists('product_categories', 'slug'),
                    'theme' => Rule::in(array_keys(config('site.themes', []))),
                    'color' => ['regex:/^#[0-9a-fA-F]{6}$/'],
                    default => 'string',
                };
                $rules['values.'.$key] = ['sometimes', 'nullable', ...(is_array($rule) ? $rule : [$rule]), ...($definition['type'] === 'number' ? [] : ['max:2000'])];
            }
            $validatedValues = $request->validate($rules)['values'] ?? [];
            foreach ($validatedValues as $key => $value) {
                $definition = $definitions[$key];
                $action->handle($key, is_bool($value) ? (int) $value : $value, $definition['group'], $definition['public']);
            }

            return ApiResponse::success(['values' => $validatedValues], 'Settings saved successfully.');
        }

        $validated = $request->validate([
            "key" => ["required", "string", "max:255", Rule::unique('settings', 'key'), Rule::notIn(collect(config('site.settings', []))->pluck('key')->all())],
            "value" => ["nullable", "string"],
            "group" => ["sometimes", "string", "max:100"],
            "is_public" => ["sometimes", "boolean"],
        ]);

        $setting = $action->handle(
            $validated["key"],
            $validated["value"] ?? null,
            $validated["group"] ?? "general",
            $validated["is_public"] ?? false
        );

        return ApiResponse::success(new SettingResource($setting), "Setting saved successfully.");
    }

    public function updateCustom(Request $request, Setting $setting): JsonResponse
    {
        $this->authorize("manage", Setting::class);
        abort_if(collect(config('site.settings', []))->contains('key', $setting->key), 404);

        $validated = $request->validate([
            'key' => ['required', 'string', 'max:255', Rule::unique('settings', 'key')->ignore($setting->id), Rule::notIn(collect(config('site.settings', []))->pluck('key')->all())],
            'value' => ['nullable', 'string'],
            'group' => ['required', 'string', 'max:100'],
            'is_public' => ['required', 'boolean'],
        ]);

        $setting->update($validated);
        cache()->forget('settings.public');

        return ApiResponse::success(new SettingResource($setting->fresh()), 'Custom setting updated successfully.');
    }

    /**
     * Generic image-setting upload — used for the logo, hero background,
     * and facility photo. Restricting to an allowlist keeps this from
     * turning into an arbitrary file-upload endpoint.
     */
    public function uploadImage(Request $request, UpsertSetting $action): JsonResponse
    {
        $this->authorize("manage", Setting::class);

        $definition = collect(config('site.settings', []))->firstWhere('key', $request->input('key'));
        $imageRules = ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'];
        if (($definition['key'] ?? null) === 'favicon') $imageRules = ['required', 'file', 'mimes:jpg,jpeg,png,webp,ico', 'max:4096'];
        $validated = $request->validate([
            "key" => ["required", "string", function ($attribute, $value, $fail) {
                $definition = collect(config('site.settings', []))->firstWhere('key', $value);
                if (($definition['type'] ?? null) !== 'image') $fail('The selected key is not an image setting.');
            }],
            "image" => $imageRules,
        ]);

        // Get existing setting
        $existing = Setting::where("key", $validated["key"])->first();

        // Delete old image if it exists
        $path = app(MediaService::class)->replace($existing?->value, $request->file("image"), "branding");

        $setting = $action->handle($validated["key"], $path, "branding", true);

        return ApiResponse::success(new SettingResource($setting), "Image updated successfully.");
    }


    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            "old_password" => ["required", "string"],
            "new_password" => ["required", Password::defaults()],
        ]);

        $user = $request->user();

        if (!Hash::check($validated["old_password"], $user->password)) {
            throw ValidationException::withMessages([
                "old_password" => ["The provided password is incorrect."],
            ]);
        }

        $user->update([
            "password" => Hash::make($validated["new_password"]),
        ]);

        return ApiResponse::success(message: "Password updated successfully.");
    }

    public function destroy(Setting $setting): JsonResponse
    {
        $this->authorize("manage", Setting::class);

        app(MediaService::class)->delete($setting->value);
        $setting->delete();
        cache()->forget('settings.public');

        return ApiResponse::success(message: "Setting deleted successfully.");
    }
}

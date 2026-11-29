<?php

namespace App\Http\Controllers\Api\Admin;

use App\Actions\Settings\DeleteSettingImage;
use App\Actions\Settings\SaveSettings;
use App\Actions\Settings\UploadSettingImage;
use App\Http\Controllers\Controller;
use App\Mail\InquiryAutoReply;
use App\Models\Inquiry;
use App\Models\Setting;
use App\Rules\SafeUrl;
use App\Rules\ValidImage;
use App\Support\ApiResponse;
use App\Support\SiteSettings;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Throwable;

class SettingController extends Controller
{
    public function index(): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        $definitions = SiteSettings::definitions();
        $custom = Setting::query()->whereNotIn('key', $definitions->keys())->orderBy('key')->get(['id', 'key', 'value', 'group', 'is_public']);

        return ApiResponse::success([
            'schema' => $definitions->values()->map(fn ($d) => collect($d)->except('default')->all())->groupBy('group'),
            'values' => SiteSettings::adminValues(),
            'custom' => $custom,
            'presets' => config('site.theme.presets'),
            'theme' => SiteSettings::theme(),
        ], 'Settings retrieved successfully.');
    }

    public function update(Request $request, SaveSettings $action): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        $definitions = SiteSettings::definitions();
        $rules = ['values' => ['required', 'array:'.$definitions->keys()->implode(',')]];

        foreach ($definitions as $key => $definition) {
            if ($definition['type'] === 'image') {
                $rules["values.$key"] = ['prohibited'];

                continue;
            }
            $typeRules = $this->rulesFor($definition);
            if ($definition['translatable']) {
                $rules["values.$key"] = ['sometimes', 'nullable', 'array:en,bn'];
                $rules["values.$key.en"] = ['nullable', ...$typeRules];
                $rules["values.$key.bn"] = ['nullable', ...$typeRules];
            } else {
                $rules["values.$key"] = ['sometimes', 'nullable', ...$typeRules];
            }
        }

        $validated = $request->validate($rules)['values'];
        if (($validated['theme_mode'] ?? null) === 'custom' && empty($validated['theme_custom_color']) && ! SiteSettings::get('theme_custom_color')) {
            throw ValidationException::withMessages(['values.theme_custom_color' => ['Choose a custom colour (#RRGGBB) or switch back to a preset.']]);
        }

        $values = $action->handle($validated);

        return ApiResponse::success(['values' => $values, 'theme' => SiteSettings::theme()], 'Settings saved successfully.');
    }

    private function rulesFor(array $definition): array
    {
        $key = $definition['key'];

        return match ($definition['type']) {
            'email' => ['string', 'email:rfc', 'max:255'],
            'url' => ['string', 'max:500', new SafeUrl(allowRelative: $key === 'header_cta_link')],
            'boolean' => ['boolean'],
            'number' => ['numeric'],
            'color' => ['string', 'regex:/^#[0-9a-fA-F]{6}$/'],
            'select' => ['string', Rule::in($definition['options'] === 'theme_presets' ? array_keys(config('site.theme.presets')) : $definition['options'])],
            'textarea' => ['string', 'max:2000'],
            default => ['string', 'max:255'],
        };
    }

    public function uploadImage(Request $request, UploadSettingImage $action): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        $request->validate(['key' => ['required', 'string', Rule::in(SiteSettings::imageKeys())]]);
        $definition = SiteSettings::definition($request->input('key'));
        $request->validate(['image' => ['required', 'file', ValidImage::branding(svg: (bool) ($definition['svg'] ?? false), ico: (bool) ($definition['ico'] ?? false))]]);

        $url = $action->handle($definition['key'], $request->file('image'));

        return ApiResponse::success(['key' => $definition['key'], 'url' => $url, 'values' => SiteSettings::adminValues()], 'Image uploaded successfully.', 201);
    }

    public function deleteImage(string $key, DeleteSettingImage $action): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        abort_unless(in_array($key, SiteSettings::imageKeys(), true), 404);
        $action->handle($key);

        return ApiResponse::success(['values' => SiteSettings::adminValues()], 'Image removed.');
    }

    public function testEmail(Request $request): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        $validated = $request->validate(['locale' => ['nullable', 'in:en,bn']]);
        $user = $request->user();
        $sample = new Inquiry([
            'reference' => 'JT-TEST', 'type' => 'project_brief', 'locale' => $validated['locale'] ?? 'en',
            'name' => $user->name, 'email' => $user->email, 'phone' => SiteSettings::get('phone'),
            'service_slug' => 'web-application-development', 'budget' => 'not_sure', 'timeline' => 'flexible',
            'message' => 'This is a test message sent from Settings → Email.',
        ]);
        $sample->created_at = now();

        try {
            Mail::to($user->email)->locale($sample->locale)->send(new InquiryAutoReply($sample));
        } catch (Throwable $e) {
            report($e);

            return response()->json(['message' => 'The test email could not be sent: '.$e->getMessage(), 'errors' => ['mail' => [$e->getMessage()]]], 422);
        }

        return ApiResponse::success(['to' => $user->email], "Test email sent to {$user->email}.");
    }

    /** Advanced: free-form custom key/value pairs (not part of the registry). */
    public function storeCustom(Request $request): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        $validated = $request->validate([
            'key' => ['required', 'string', 'max:100', 'alpha_dash:ascii', Rule::unique('settings', 'key'), Rule::notIn(SiteSettings::definitions()->keys()->all())],
            'value' => ['nullable', 'string', 'max:5000'],
            'is_public' => ['boolean'],
        ]);
        $setting = Setting::create([...$validated, 'group' => 'custom', 'is_public' => $request->boolean('is_public')]);
        SiteSettings::clearCache();

        return ApiResponse::success($setting->only(['id', 'key', 'value', 'group', 'is_public']), 'Custom setting created.', 201);
    }

    public function updateCustom(Request $request, Setting $setting): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        abort_if(SiteSettings::definitions()->has($setting->key), 404);
        $validated = $request->validate(['value' => ['nullable', 'string', 'max:5000'], 'is_public' => ['boolean']]);
        $setting->update(['value' => $validated['value'] ?? null, 'is_public' => $request->boolean('is_public')]);
        SiteSettings::clearCache();

        return ApiResponse::success($setting->only(['id', 'key', 'value', 'group', 'is_public']), 'Custom setting updated.');
    }

    public function destroyCustom(Setting $setting): JsonResponse
    {
        $this->authorize('manage', Setting::class);
        abort_if(SiteSettings::definitions()->has($setting->key), 404);
        $setting->delete();
        SiteSettings::clearCache();

        return ApiResponse::success(message: 'Custom setting deleted.');
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'old_password' => ['required', 'string'],
            'new_password' => ['required', 'confirmed', Password::defaults()],
        ]);
        if (! Hash::check($validated['old_password'], $request->user()->password)) {
            throw ValidationException::withMessages(['old_password' => ['The current password is incorrect.']]);
        }
        $request->user()->update(['password' => Hash::make($validated['new_password'])]);

        return ApiResponse::success(message: 'Password updated successfully.');
    }
}

<?php

namespace App\Rules;

use App\Services\SvgSanitizer;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Http\UploadedFile;

/**
 * Real-image validation: never trusts the client MIME type or extension.
 * Checks size, finfo MIME, getimagesize() and a pixel-dimension guard.
 */
class ValidImage implements ValidationRule
{
    public const RASTER = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];

    public const ICO = ['image/vnd.microsoft.icon', 'image/x-icon', 'image/ico'];

    public function __construct(
        private readonly ?int $maxKb = null,
        private readonly bool $allowSvg = false,
        private readonly bool $allowIco = false,
    ) {}

    public static function branding(bool $svg = false, bool $ico = false): self
    {
        return new self((int) config('site.media.branding_max_kb'), $svg, $ico);
    }

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $label = __('validation.attributes.image') !== 'validation.attributes.image' ? __('validation.attributes.image') : 'image';

        if (! $value instanceof UploadedFile || ! $value->isValid()) {
            $fail(__('media.upload_failed'));

            return;
        }

        $path = $value->getRealPath();
        $size = (int) $value->getSize();
        if (! $path || $size === 0) {
            $fail(__('media.empty'));

            return;
        }

        $mime = self::detectMime($path);

        if ($mime === 'image/svg+xml') {
            if (! $this->allowSvg) {
                $fail(__('media.svg_not_allowed'));

                return;
            }
            if ($size > (int) config('site.media.svg_max_kb') * 1024) {
                $fail(__('media.too_large', ['max' => round(config('site.media.svg_max_kb')).' KB']));

                return;
            }
            if (app(SvgSanitizer::class)->sanitize((string) file_get_contents($path)) === null) {
                $fail(__('media.invalid_svg'));
            }

            return;
        }

        $maxKb = $this->maxKb ?? (int) config('site.media.max_kb');
        if ($size > $maxKb * 1024) {
            $fail(__('media.too_large', ['max' => self::humanKb($maxKb)]));

            return;
        }

        $isIco = in_array($mime, self::ICO, true);
        if ($isIco && ! $this->allowIco) {
            $fail(__('media.wrong_type'));

            return;
        }
        if (! $isIco && ! array_key_exists($mime, self::RASTER)) {
            $fail(__('media.wrong_type'));

            return;
        }

        $info = @getimagesize($path);
        if ($info === false || ($info[0] ?? 0) < 1 || ($info[1] ?? 0) < 1) {
            $fail(__('media.corrupt'));

            return;
        }

        $max = (int) config('site.media.max_dimension');
        if ($info[0] > $max || $info[1] > $max || $info[0] * $info[1] > 40_000_000) {
            $fail(__('media.too_many_pixels', ['max' => $max]));
        }
    }

    public static function detectMime(string $path): string
    {
        $mime = (string) (new \finfo(FILEINFO_MIME_TYPE))->file($path);
        if (in_array($mime, ['text/xml', 'application/xml', 'text/plain', 'text/html'], true)) {
            $head = (string) file_get_contents($path, false, null, 0, 2048);
            if (preg_match('/<svg[\s>]/i', $head)) {
                return 'image/svg+xml';
            }
        }

        return $mime;
    }

    private static function humanKb(int $kb): string
    {
        return $kb >= 1024 ? rtrim(rtrim(number_format($kb / 1024, 1), '0'), '.').' MB' : $kb.' KB';
    }
}

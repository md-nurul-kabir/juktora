<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/** Absolute http(s) URL only (optionally mailto:). Rejects javascript:, data:, etc. */
class SafeUrl implements ValidationRule
{
    public function __construct(private readonly bool $allowMailto = false, private readonly bool $allowRelative = false) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $value = trim((string) $value);
        if ($value === '') {
            return;
        }
        if ($this->allowRelative && preg_match('#^/(?!/)#', $value)) {
            return;
        }
        if ($this->allowMailto && preg_match('/^mailto:[^@\s]+@[^@\s]+\.[^@\s]+$/i', $value)) {
            return;
        }
        $scheme = strtolower((string) parse_url($value, PHP_URL_SCHEME));
        if (! in_array($scheme, ['http', 'https'], true) || ! filter_var($value, FILTER_VALIDATE_URL) || ! parse_url($value, PHP_URL_HOST)) {
            $fail(__('validation.url', ['attribute' => str_replace('_', ' ', $attribute)]));
        }
    }
}

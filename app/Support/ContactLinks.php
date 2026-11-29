<?php

namespace App\Support;

class ContactLinks
{
    /** Normalise a Bangladeshi/international number to wa.me digits (e.g. 01933190565 → 8801933190565). */
    public static function whatsappDigits(?string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', (string) $raw) ?? '';

        if ($digits === '') {
            return null;
        }
        if (str_starts_with($digits, '880')) {
            return strlen($digits) >= 12 ? $digits : null;
        }
        if (str_starts_with($digits, '0')) {
            $normalised = '880'.substr($digits, 1);

            return strlen($normalised) === 13 ? $normalised : null;
        }
        if (strlen($digits) === 10 && str_starts_with($digits, '1')) {
            return '880'.$digits;
        }

        return null;
    }

    public static function whatsapp(?string $raw, ?string $text = null): ?string
    {
        $digits = self::whatsappDigits($raw);
        if (! $digits) {
            return null;
        }

        return 'https://wa.me/'.$digits.($text ? '?text='.rawurlencode($text) : '');
    }

    /** tel: link keeping a leading + and digits only. */
    public static function phoneHref(?string $raw): ?string
    {
        $raw = trim((string) $raw);
        $digits = preg_replace('/\D+/', '', $raw) ?? '';
        if (strlen($digits) < 6) {
            return null;
        }

        return 'tel:'.(str_starts_with($raw, '+') ? '+' : '').$digits;
    }
}

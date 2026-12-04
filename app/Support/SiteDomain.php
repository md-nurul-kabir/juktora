<?php

namespace App\Support;

/**
 * The public domain shown in example addresses, such as yourhotel.juktora.tech.
 *
 * It follows the host of APP_URL, so moving the site to juktora.com later is an .env change.
 * SITE_DOMAIN overrides it. Local addresses (localhost, an IP) fall back to juktora.tech.
 */
class SiteDomain
{
    public const FALLBACK = 'juktora.tech';

    public static function resolve(?string $appUrl, ?string $override = null): string
    {
        $override = strtolower(trim((string) $override));
        if ($override !== '') {
            return $override;
        }

        $host = strtolower((string) parse_url((string) $appUrl, PHP_URL_HOST));
        $host = (string) preg_replace('/^www\./', '', $host);

        return str_contains($host, '.') && filter_var($host, FILTER_VALIDATE_IP) === false ? $host : self::FALLBACK;
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Locale precedence: ?lang= → X-Locale header → URL prefix (/bn/...) → default (en).
 * Invalid values fall back to the default locale.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = self::resolve($request);
        app()->setLocale($locale);
        $request->attributes->set('locale', $locale);

        $response = $next($request);
        $response->headers->set('Content-Language', $locale);
        $vary = array_filter(array_map('trim', explode(',', (string) $response->headers->get('Vary'))));
        if (! in_array('X-Locale', $vary, true)) {
            $vary[] = 'X-Locale';
        }
        $response->headers->set('Vary', implode(', ', $vary));

        return $response;
    }

    public static function supported(): array
    {
        return array_keys(config('site.locales', ['en' => 'English']));
    }

    public static function resolve(Request $request): string
    {
        $default = config('site.default_locale', 'en');
        $supported = self::supported();

        foreach ([$request->query('lang'), $request->header('X-Locale')] as $candidate) {
            if (is_string($candidate) && $candidate !== '') {
                return in_array($candidate, $supported, true) ? $candidate : $default;
            }
        }

        $first = $request->segment(1);
        if (is_string($first) && $first !== $default && in_array($first, $supported, true)) {
            return $first;
        }

        return $default;
    }
}

<?php

namespace App\Services;

use enshrined\svgSanitize\Sanitizer;

/** Removes scripts, event handlers and external references from SVG uploads. */
class SvgSanitizer
{
    public function sanitize(string $svg): ?string
    {
        if (trim($svg) === '' || ! preg_match('/<svg[\s>]/i', $svg)) {
            return null;
        }

        $sanitizer = new Sanitizer;
        $sanitizer->removeRemoteReferences(true);
        $sanitizer->removeXMLTag(true);
        $clean = $sanitizer->sanitize($svg);

        if (! is_string($clean) || ! preg_match('/<svg[\s>]/i', $clean)) {
            return null;
        }
        // Defence in depth: the sanitiser should already have removed these.
        if (preg_match('/<script|\son[a-z]+\s*=|javascript:/i', $clean)) {
            return null;
        }

        return $clean;
    }
}

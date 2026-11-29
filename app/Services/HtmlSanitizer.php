<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    private const TAGS = ['p', 'br', 'h2', 'h3', 'h4', 'strong', 'em', 'u', 'ul', 'ol', 'li', 'blockquote', 'a', 'img', 'figure', 'figcaption'];

    public function clean(?string $html): string
    {
        if (! $html) {
            return '';
        }
        if (! class_exists(DOMDocument::class)) {
            $html = preg_replace('#<(script|style|iframe|object|svg)[^>]*>.*?</\\1>#is', '', $html) ?? '';
            $html = strip_tags($html, '<p><br><h2><h3><h4><strong><em><u><ul><ol><li><blockquote><a><img><figure><figcaption>');
            $html = preg_replace('/\\s+on[a-z]+\\s*=\\s*("[^"]*"|\'[^\']*\'|[^\\s>]+)/i', '', $html) ?? '';

            return preg_replace_callback("/\\s+(href|src)\\s*=\\s*(\"[^\"]*\"|'[^']*'|[^\\s>]+)/i", function (array $match): string {
                $url = trim($match[2], "\"'");

                return preg_match('/^(javascript|data|vbscript):/i', html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8')) ? '' : $match[0];
            }, $html) ?? '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previous = libxml_use_internal_errors(true);
        $document->loadHTML('<?xml encoding="UTF-8"><div id="content">'.$html.'</div>', LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);
        libxml_clear_errors();
        libxml_use_internal_errors($previous);
        $root = $document->getElementsByTagName('div')->item(0);
        if (! $root) {
            return '';
        }
        $this->cleanChildren($root);

        $result = '';
        foreach ($root->childNodes as $child) {
            $result .= $document->saveHTML($child);
        }

        return $result;
    }

    private function cleanChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $node) {
            if (! $node instanceof DOMElement) {
                continue;
            }
            $tag = strtolower($node->tagName);
            if (! in_array($tag, self::TAGS, true)) {
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'svg'], true)) {
                    $parent->removeChild($node);
                } else {
                    $this->cleanChildren($node);
                    while ($node->firstChild) {
                        $parent->insertBefore($node->firstChild, $node);
                    }
                    $parent->removeChild($node);
                }

                continue;
            }
            foreach (iterator_to_array($node->attributes) as $attribute) {
                $name = strtolower($attribute->name);
                $allowed = $tag === 'a' ? ['href', 'target', 'rel'] : ($tag === 'img' ? ['src', 'alt'] : []);
                if (! in_array($name, $allowed, true) || str_starts_with($name, 'on')) {
                    $node->removeAttribute($attribute->name);

                    continue;
                }
                if (in_array($name, ['href', 'src'], true) && ! $this->safeUrl($attribute->value, $tag === 'a')) {
                    $node->removeAttribute($attribute->name);
                }
            }
            if ($tag === 'a' && $node->hasAttribute('target')) {
                $node->setAttribute('rel', 'noopener noreferrer');
            }
            $this->cleanChildren($node);
        }
    }

    private function safeUrl(string $url, bool $allowMailto): bool
    {
        $url = trim(html_entity_decode($url, ENT_QUOTES | ENT_HTML5, 'UTF-8'));
        if ($url === '' || str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return true;
        }
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        return in_array($scheme, $allowMailto ? ['http', 'https', 'mailto', 'tel'] : ['http', 'https'], true);
    }
}

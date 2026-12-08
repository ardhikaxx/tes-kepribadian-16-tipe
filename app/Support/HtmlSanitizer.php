<?php

namespace App\Support;

class HtmlSanitizer
{
    public static function clean(?string $html): string
    {
        if ($html === null || trim($html) === '') {
            return '';
        }

        // Remove script, style, iframe, object, embed tags and their contents
        $cleaned = preg_replace('#<(script|style|iframe|object|embed|form|input|button)[^>]*>.*?</\1>#is', '', $html) ?? $html;

        // Allow only safe editorial HTML tags
        $allowedTags = '<h1><h2><h3><h4><h5><h6><p><br><hr><ul><ol><li><strong><b><em><i><u><blockquote><code><pre><a><table><thead><tbody><tr><th><td>';
        $cleaned = strip_tags($cleaned, $allowedTags);

        // Strip inline event handlers (on*) and javascript:/data: href/src values
        $cleaned = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $cleaned) ?? $cleaned;
        $cleaned = preg_replace('/(href|src)\s*=\s*(["\'])\s*(?:javascript|vbscript|data):[^"\']*\2/i', '$1=$2#$2', $cleaned) ?? $cleaned;

        return trim($cleaned);
    }
}

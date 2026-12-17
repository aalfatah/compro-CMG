<?php

namespace App\Core\Services;

class HtmlSanitizerService
{
    /**
     * Clean CMS rich-text HTML by stripping unsafe tags and event-handler attributes.
     */
    public function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return $html;
        }

        $allowed = '<p><br><strong><b><em><i><u><ul><ol><li><h1><h2><h3><h4><h5><h6><a><blockquote><table><thead><tbody><tr><th><td><hr><span><div>';
        $stripped = strip_tags($html, $allowed);

        // Remove inline JS event handlers (onclick, onload, onerror, etc.) and javascript: URIs
        $stripped = preg_replace('/\son[a-z]+\s*=\s*(["\']).*?\1/is', '', $stripped) ?? $stripped;
        $stripped = preg_replace('/\son[a-z]+\s*=\s*[^\s>]+/is', '', $stripped) ?? $stripped;
        $stripped = preg_replace('/(href|src)\s*=\s*(["\'])\s*javascript:.*?\2/is', '$1="#"', $stripped) ?? $stripped;

        return trim($stripped);
    }
}

<?php

namespace App\Services;

class HtmlSanitizerService
{
    /**
     * Sanitizes rich HTML from CKEditor 5 to prevent Stored XSS attacks.
     * Uses mews/purifier when available, with a strict fallback sanitizer.
     */
    public function clean(?string $html): ?string
    {
        if ($html === null || trim($html) === '') {
            return null;
        }

        if (class_exists(\Mews\Purifier\Facades\Purifier::class)) {
            try {
                return \Mews\Purifier\Facades\Purifier::clean($html);
            } catch (\Throwable $e) {
                // Fall back to strict built-in sanitizer if purifier cache dir isn't writable
            }
        }

        // Remove dangerous tags and their contents completely
        $clean = preg_replace('#<(script|iframe|object|embed|form|style|svg|math)[^>]*>.*?</\1>#is', '', $html);
        $clean = preg_replace('#<(script|iframe|object|embed|meta|link|base)[^>]*?/?>#is', '', (string) $clean);

        // Allow only safe formatting HTML tags
        $allowedTags = '<p><br><strong><b><em><i><u><s><ul><ol><li><h1><h2><h3><h4><h5><h6><blockquote><a><table><thead><tbody><tr><th><td><hr><figure><img><span><div>';
        $clean = strip_tags((string) $clean, $allowedTags);

        // Strip inline JS event handlers (onclick, onerror, onload, etc.)
        $clean = preg_replace('/\s+on[a-z]+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean);

        // Neutralize javascript: and data: URIs in href/src
        $clean = preg_replace('/(href|src)\s*=\s*("|\')\s*(javascript|vbscript|data):[^"\']*\2/i', '$1="#"', (string) $clean);

        return trim((string) $clean);
    }

    /**
     * Validates that optional JSON-LD schema markup is strictly valid JSON.
     */
    public function validateJsonLd(?string $schema): ?string
    {
        if ($schema === null || trim($schema) === '') {
            return null;
        }

        $trimmed = trim($schema);
        json_decode($trimmed, true);

        if (json_last_error() !== JSON_ERROR_NONE) {
            return null;
        }

        return $trimmed;
    }
}

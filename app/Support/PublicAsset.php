<?php

namespace App\Support;

final class PublicAsset
{
    /**
     * Resolve the filesystem path for a public asset, checking Laravel's
     * public_path() as well as the web server's DOCUMENT_ROOT (cPanel public_html).
     */
    public static function path(string $relativePath): ?string
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        if ($clean === '') {
            return null;
        }

        $relativeOs = str_replace('/', DIRECTORY_SEPARATOR, $clean);
        $candidates = [
            public_path($relativeOs),
        ];

        $docRoot = $_SERVER['DOCUMENT_ROOT'] ?? '';
        if (is_string($docRoot) && $docRoot !== '') {
            $candidates[] = rtrim($docRoot, '/\\').DIRECTORY_SEPARATOR.$relativeOs;
        }

        foreach (array_unique($candidates) as $candidate) {
            if (is_file($candidate) && is_readable($candidate)) {
                return $candidate;
            }
        }

        return null;
    }

    /**
     * Return a cache-busted asset URL without throwing if the file is missing on disk.
     */
    public static function url(string $relativePath): string
    {
        $clean = ltrim(str_replace('\\', '/', $relativePath), '/');
        $fullPath = self::path($clean);

        if ($fullPath !== null) {
            $mtime = @filemtime($fullPath);
            if ($mtime !== false) {
                return asset($clean).'?v='.$mtime;
            }
        }

        return asset($clean);
    }

    /**
     * Safely read filemtime() for an absolute file path without raising warnings.
     */
    public static function mtime(string $absolutePath, string $fallback = '1'): string
    {
        if (is_file($absolutePath)) {
            $mtime = @filemtime($absolutePath);
            if ($mtime !== false) {
                return (string) $mtime;
            }
        }

        return $fallback;
    }
}

<?php

namespace App\Support;

use Illuminate\Support\Str;

/**
 * Formats client or demo hostnames for visual mockup browser address bars.
 */
class DisplayHost
{
    private const TEMPLATE_SUFFIXES = [
        '.vercel.app',
        '.github.io',
        '.netlify.app',
        '.pages.dev',
    ];

    /**
     * Returns a clean display hostname without exposing raw template subdomains.
     */
    public static function for(string $url, string $brand = '', ?string $explicit = null): string
    {
        if (is_string($explicit) && $explicit !== '') {
            return $explicit;
        }

        $host = strtolower(parse_url($url, PHP_URL_HOST) ?: 'xar.biz.id');
        if (str_starts_with($host, 'www.')) {
            $host = substr($host, 4);
        }

        foreach (self::TEMPLATE_SUFFIXES as $suffix) {
            if ($host === ltrim($suffix, '.') || str_ends_with($host, $suffix)) {
                $normalized = str_replace(['.', '&', '/'], ['-', ' ', '-'], $brand);
                $slug = Str::slug($normalized);
                if ($slug === '') {
                    $slug = Str::slug(strtok($host, '.') ?: 'demo');
                }
                return 'demo.duniawebsite.id/'.$slug;
            }
        }

        return $host;
    }
}

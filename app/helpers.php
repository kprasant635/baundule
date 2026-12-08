<?php

use App\Support\Settings;

if (! function_exists('setting')) {
    /** Read a site setting (cached), falling back to the default in config/site.php. */
    function setting(string $key, $default = null)
    {
        $value = Settings::all()[$key] ?? null;

        if ($value === null || $value === '') {
            return $default ?? config("site.defaults.$key");
        }

        return $value;
    }
}

if (! function_exists('media')) {
    /** Public URL for an uploaded file path or an absolute URL. */
    function media(?string $path, ?string $fallback = null): string
    {
        if (! $path) {
            return $fallback ?? asset('images/placeholder.svg');
        }
        if (preg_match('#^(https?:)?//#', $path) || str_starts_with($path, 'data:')) {
            return $path;
        }
        if (str_starts_with($path, '/')) {
            return asset(ltrim($path, '/'));
        }

        // Build from the current request host (not APP_URL) so uploads work on any domain or tunnel.
        return asset('storage/'.ltrim($path, '/'));
    }
}

if (! function_exists('money')) {
    function money($amount, int $decimals = 0): string
    {
        return setting('currency_symbol', '$').number_format((float) $amount, $decimals);
    }
}

if (! function_exists('lines')) {
    /** Split a multi-line setting into a trimmed, non-empty array. */
    function lines(?string $text): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\r?\n/', (string) $text))));
    }
}

if (! function_exists('map_embed')) {
    function map_embed(?string $query): ?string
    {
        if (! $query) {
            return null;
        }
        if (str_starts_with($query, 'http')) {
            return $query;
        }

        return 'https://maps.google.com/maps?q='.urlencode($query).'&z=12&output=embed';
    }
}

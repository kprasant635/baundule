<?php

namespace App\Support;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

/** In-memory + cache-backed store for site settings; flushed whenever a Setting changes. */
class Settings
{
    protected static ?array $values = null;

    public static function all(): array
    {
        if (static::$values === null) {
            try {
                static::$values = Cache::rememberForever('site_settings', fn () => Schema::hasTable('settings')
                    ? Setting::pluck('value', 'key')->all()
                    : []);
            } catch (\Throwable) {
                static::$values = [];
            }
        }

        return static::$values;
    }

    public static function flush(): void
    {
        static::$values = null;
        Cache::forget('site_settings');
    }
}

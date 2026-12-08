<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $fillable = [
        'key',
        'value',
    ];

    public static function getValue(string $key, ?string $default = null): ?string
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    /**
     * @return array<string, string|null>
     */
    public static function allCached(): array
    {
        try {
            return Cache::remember('site_settings_all', 300, function (): array {
                return static::query()->pluck('value', 'key')->toArray();
            });
        } catch (\Throwable) {
            return [];
        }
    }

    public static function setValue(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );

        Cache::forget('site_settings_all');
    }

    public static function clearCache(): void
    {
        Cache::forget('site_settings_all');
    }
}

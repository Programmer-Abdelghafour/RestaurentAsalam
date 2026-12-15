<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    public const CACHE_KEY = 'restaurant.settings';

    /** @var array<string, string|null>|null */
    private static ?array $resolved = null;

    protected $fillable = [
        'key',
        'value',
    ];

    protected static function booted(): void
    {
        static::saved(fn () => static::flushCache());
        static::deleted(fn () => static::flushCache());
    }

    /**
     * All restaurant settings merged over the config defaults.
     *
     * @return array<string, string|null>
     */
    public static function allSettings(): array
    {
        if (static::$resolved !== null) {
            return static::$resolved;
        }

        $defaults = config('restaurant.defaults', []);

        $stored = Cache::rememberForever(self::CACHE_KEY, function () {
            return Schema::hasTable('settings')
                ? static::query()->pluck('value', 'key')->all()
                : [];
        });

        return static::$resolved = array_merge($defaults, array_filter($stored, fn ($value) => $value !== null));
    }

    public static function get(string $key, ?string $default = null): ?string
    {
        return static::allSettings()[$key] ?? $default;
    }

    /**
     * @param  array<string, string|null>  $values
     */
    public static function putMany(array $values): void
    {
        foreach ($values as $key => $value) {
            static::updateOrCreate(['key' => $key], ['value' => $value]);
        }

        static::flushCache();
    }

    public static function flushCache(): void
    {
        static::$resolved = null;
        Cache::forget(self::CACHE_KEY);
    }
}

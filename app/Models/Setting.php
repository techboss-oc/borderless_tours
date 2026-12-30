<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Setting extends Model
{
    protected $guarded = ['id'];

    private const CACHE_KEY = 'borderless.settings';

    protected static function booted(): void
    {
        static::saved(fn () => static::flush());
        static::deleted(fn () => static::flush());
    }

    public static function flush(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /** @return array<string,mixed> */
    public static function all_(): array
    {
        return Cache::rememberForever(self::CACHE_KEY, function () {
            try {
                return static::query()->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                return []; // database not migrated yet
            }
        });
    }

    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::all_();
        if (array_key_exists($key, $all) && $all[$key] !== null) {
            return $all[$key];
        }
        if (func_num_args() > 1 && $default !== null) {
            return $default;
        }

        return static::definition($key)['default'] ?? $default;
    }

    public static function set(string $key, mixed $value): void
    {
        $def = static::definition($key, true);
        static::query()->updateOrCreate(['key' => $key], ['group' => $def['group'] ?? 'general', 'value' => $value]);
    }

    /** @return array{group?:string,label?:string,type?:string,default?:mixed} */
    public static function definition(string $key, bool $withGroup = false): array
    {
        foreach (config('borderless.settings', []) as $group => $cfg) {
            if (isset($cfg['fields'][$key])) {
                return $cfg['fields'][$key] + ($withGroup ? ['group' => $group] : []);
            }
        }

        return [];
    }
}

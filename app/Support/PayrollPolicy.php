<?php

namespace App\Support;

use App\Models\PayrollPolicySetting;
use Illuminate\Support\Facades\Cache;

/**
 * Static helper for reading payroll policy settings with a 1-hour cache.
 *
 * Usage:
 *   PayrollPolicy::get('retro_pay_mode', 'separate') // → 'separate' | 'merged'
 *   PayrollPolicy::getAll()                           // → ['retro_pay_mode' => 'separate', ...]
 *   PayrollPolicy::bust()                             // → clears the cache on settings update
 */
class PayrollPolicy
{
    private const CACHE_KEY = 'payroll_policy_settings';
    private const CACHE_TTL = 3600; // 1 hour

    /**
     * Get a single policy setting value by key.
     */
    public static function get(string $key, mixed $default = null): mixed
    {
        $all = static::getAll();

        return $all[$key] ?? $default;
    }

    /**
     * Get all policy settings as a flat key → value map.
     */
    public static function getAll(): array
    {
        return Cache::remember(self::CACHE_KEY, self::CACHE_TTL, function () {
            return PayrollPolicySetting::all()
                ->pluck('value', 'key')
                ->toArray();
        });
    }

    /**
     * Bust the cached settings — call after any save/update.
     */
    public static function bust(): void
    {
        Cache::forget(self::CACHE_KEY);
    }
}

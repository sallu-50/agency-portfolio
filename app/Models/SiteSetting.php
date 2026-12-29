<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'value',
        'group',
        'label',
        'type',
        'sort_order',
    ];

    /** @var array<string, ?string>|null */
    protected static ?array $allSettings = null;

    protected static function booted(): void
    {
        static::saved(fn () => static::clearMemoryCache());
        static::deleted(fn () => static::clearMemoryCache());
    }

    public static function clearMemoryCache(): void
    {
        static::$allSettings = null;
    }

    /**
     * Get a setting value by key, with optional fallback default.
     */
    public static function get(string $key, ?string $default = null): ?string
    {
        try {
            if (static::$allSettings === null) {
                static::$allSettings = static::query()->pluck('value', 'key')->all();
            }

            // Unify careers_email to contact_email fallback if careers_email does not exist
            if ($key === 'careers_email') {
                $val = static::$allSettings['careers_email'] ?? null;
                if ($val !== null && $val !== '') {
                    return $val;
                }
                return static::get('contact_email', $default);
            }

            $val = static::$allSettings[$key] ?? null;
            if ($val !== null && $val !== '') {
                return $val;
            }
        } catch (\Throwable $e) {
            // In case table is not ready or during tests
        }

        return $default;
    }

    /**
     * Get a JSON-encoded setting array by key, with optional fallback default.
     *
     * @param  array<mixed>  $default
     * @return array<mixed>
     */
    public static function getJson(string $key, array $default = []): array
    {
        $raw = static::get($key);
        if ($raw === null || $raw === '') {
            return $default;
        }

        $decoded = json_decode($raw, true);

        return is_array($decoded) && $decoded !== [] ? $decoded : $default;
    }

    /**
     * Set a setting value by key.
     */
    public static function set(string $key, ?string $value, string $group = 'general', ?string $label = null, string $type = 'text'): self
    {
        return static::updateOrCreate(
            ['key' => $key],
            [
                'value' => $value,
                'group' => $group,
                'label' => $label ?? ucwords(str_replace('_', ' ', $key)),
                'type' => $type,
            ]
        );
    }
}

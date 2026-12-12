<?php

namespace App\Services;

use App\Models\Setting;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Schema;
use Throwable;

class SettingsService
{
    private const CACHE_KEY = 'app_settings_all_v1';

    /** @var array<string, mixed>|null */
    private ?array $memoryCache = null;

    public function all(): array
    {
        if ($this->memoryCache !== null) {
            return $this->memoryCache;
        }

        try {
            if (! Schema::hasTable('settings')) {
                return [];
            }

            $this->memoryCache = Cache::remember(self::CACHE_KEY, now()->addHours(6), function (): array {
                $rows = Setting::query()->get();
                $result = [];

                foreach ($rows as $row) {
                    $result[$row->key] = $this->decodeValue($row);
                }

                return $result;
            });

            return $this->memoryCache;
        } catch (Throwable) {
            return [];
        }
    }

    public function get(string $key, mixed $default = null): mixed
    {
        $all = $this->all();

        if (! array_key_exists($key, $all) || $all[$key] === null || $all[$key] === '') {
            return $default;
        }

        return $all[$key];
    }

    public function localized(string $key, ?string $locale = null, string $default = ''): string
    {
        $locale = $locale ?: app()->getLocale();
        $val = $this->get($key);

        if (is_array($val)) {
            return (string) ($val[$locale] ?? $val['en'] ?? $default);
        }

        return (string) ($val ?: $default);
    }

    public function set(string $key, mixed $value, string $group = 'general', string $type = 'string', bool $encrypt = false): Setting
    {
        $stored = $value;

        if ($type === 'json' && is_array($value)) {
            $stored = json_encode($value, JSON_UNESCAPED_UNICODE);
        } elseif ($type === 'boolean') {
            $stored = $value ? '1' : '0';
        } else {
            $stored = $value === null ? null : (string) $value;
        }

        if ($encrypt && filled($stored)) {
            $stored = Crypt::encryptString($stored);
        }

        $setting = Setting::query()->updateOrCreate(
            ['key' => $key],
            [
                'group' => $group,
                'value' => $stored,
                'type' => $type,
                'is_encrypted' => $encrypt,
            ]
        );

        $this->clearCache();

        return $setting;
    }

    public function clearCache(): void
    {
        $this->memoryCache = null;
        Cache::forget(self::CACHE_KEY);
    }

    public function formatMoney(float|int|string|null $amount, ?string $currencyCode = null): string
    {
        if ($amount === null || $amount === '') {
            return '';
        }

        $numeric = (float) $amount;
        $code = $currencyCode ?: (string) $this->get('currency.code', 'USD');
        $symbol = (string) $this->get('currency.symbol', $code === 'BDT' ? '৳' : '$');
        $position = (string) $this->get('currency.position', 'before');
        $formatted = number_format($numeric, 2);

        return $position === 'after'
            ? "{$formatted} {$symbol}"
            : "{$symbol}{$formatted}";
    }

    public function brandName(?string $locale = null): string
    {
        return $this->localized('brand.name', $locale, config('app.name', 'AI Implementation Studio'));
    }

    private function decodeValue(Setting $row): mixed
    {
        $raw = $row->value;

        if ($row->is_encrypted && filled($raw)) {
            try {
                $raw = Crypt::decryptString($raw);
            } catch (Throwable) {
                return null;
            }
        }

        return match ($row->type) {
            'boolean' => in_array($raw, ['1', 'true', true, 1], true),
            'integer' => (int) $raw,
            'float' => (float) $raw,
            'json' => is_string($raw) ? (json_decode($raw, true) ?? []) : (is_array($raw) ? $raw : []),
            default => $raw,
        };
    }
}
